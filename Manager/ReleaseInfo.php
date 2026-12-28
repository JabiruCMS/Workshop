<?php

namespace Modules\Workshop\Manager;

use Composer\InstalledVersions;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

/**
 * What is installed in a directory: a module, a theme or the project itself.
 *
 * version()    The release Composer installed there: its tag, or a branch name such as dev-master.
 *              The project itself, and anything Composer did not install, take the newest entry
 *              of their CHANGELOG.md instead.
 * commit()     The commit that is running. Read from .git when the directory is a checkout,
 *              otherwise the commit Composer recorded for the archive it downloaded.
 * changelog()  CHANGELOG.md as HTML.
 *
 * CHANGELOG.md has one "## v1.2.3 (2026-12-28)" heading per release, newest first.
 */
class ReleaseInfo
{
    private const COMMIT_LENGTH = 7;

    public function __construct(private readonly Filesystem $files)
    {
    }

    /**
     * Version and commit in one string for display, such as "v13.0 (2a09572)". Null when neither is known.
     */
    public function label(string $directory): ?string
    {
        $version = $this->version($directory);
        $commit = $this->commit($directory);

        if ($version !== null && $commit !== null) {
            return "$version ($commit)";
        }

        return $version ?? $commit;
    }

    public function version(string $directory): ?string
    {
        $package = $this->installedPackage($directory);

        return $package !== null
            ? InstalledVersions::getPrettyVersion($package)
            : $this->changelogVersion($directory);
    }

    public function commit(string $directory): ?string
    {
        $commit = $this->checkedOutCommit($directory);

        if ($commit === null && ($package = $this->installedPackage($directory)) !== null) {
            $commit = InstalledVersions::getReference($package);
        }

        return $commit ? substr($commit, 0, self::COMMIT_LENGTH) : null;
    }

    /**
     * The newest release named in the directory's CHANGELOG.md: its first heading that starts with a version number.
     */
    public function changelogVersion(string $directory): ?string
    {
        $changelog = $this->changelogSource($directory);

        if ($changelog !== null && preg_match('/^#{1,3}[ \t]*\[?(v?\d+(?:\.\d+)+[0-9A-Za-z.\-]*)/m', $changelog, $match)) {
            return $match[1];
        }

        return null;
    }

    /**
     * The directory's CHANGELOG.md as HTML, or null when it has none. Any HTML written in the file is shown as text.
     */
    public function changelog(string $directory): ?string
    {
        $changelog = $this->changelogSource($directory);

        return $changelog === null
            ? null
            : Str::markdown($changelog, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }

    private function changelogSource(string $directory): ?string
    {
        $path = rtrim($directory, '/') . '/CHANGELOG.md';

        return $this->files->isFile($path) ? $this->files->get($path) : null;
    }

    /**
     * The Composer package in the directory, when Composer installed it. The project itself is not one:
     * Composer only knows the branch it sits on.
     */
    private function installedPackage(string $directory): ?string
    {
        $path = rtrim($directory, '/') . '/composer.json';

        if (! class_exists(InstalledVersions::class) || ! $this->files->isFile($path)) {
            return null;
        }

        $name = json_decode($this->files->get($path), true)['name'] ?? null;

        if (! is_string($name) || $name === (InstalledVersions::getRootPackage()['name'] ?? null)) {
            return null;
        }

        return InstalledVersions::isInstalled($name) ? $name : null;
    }

    /**
     * The commit a git checkout is on, read from its .git folder without running git.
     */
    private function checkedOutCommit(string $directory): ?string
    {
        $git = rtrim($directory, '/') . '/.git';

        if (! $this->files->isFile("$git/HEAD")) {
            return null;
        }

        $head = trim($this->files->get("$git/HEAD"));

        // a commit checked out directly, such as a tag
        if (! str_starts_with($head, 'ref:')) {
            return $this->asCommit($head);
        }

        // a branch: its commit is in a file of its own, or in the list of packed references
        $reference = trim(substr($head, 4));

        if ($this->files->isFile("$git/$reference")) {
            return $this->asCommit(trim($this->files->get("$git/$reference")));
        }

        if ($this->files->isFile("$git/packed-refs")) {
            foreach (preg_split('/\R/', $this->files->get("$git/packed-refs")) as $line) {
                if (str_ends_with($line, ' ' . $reference)) {
                    return $this->asCommit(strtok($line, ' '));
                }
            }
        }

        return null;
    }

    private function asCommit(string $value): ?string
    {
        return preg_match('/^[0-9a-f]{7,64}$/', $value) ? $value : null;
    }
}
