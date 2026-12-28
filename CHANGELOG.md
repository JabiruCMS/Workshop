# Workshop Module

## v13.1.1 (2026-12-28)
 * [REMOVED] the Composer `conflict` rule against older Translation modules: modules do not constrain each other

## v13.1 (2026-12-28)
 * [FEATURE] component reference page (Workshop > Components): the parts module pages are built from, each with its markup
 * [FEATURE] the version of a module or theme is the release Composer installed, with the commit that is running; their pages show `CHANGELOG.md`
 * [FEATURE] the version in the footer is the project's own (its `CHANGELOG.md` and commit) and links to the project's changelog page
 * translations live in the module itself (they were in the Translation module); Czech added
 * update together with the Translation module v13.1: that release no longer carries this module's translations
 * [REMOVED] `changelog.yml` is no longer read

## v13.0 (2026-12-06)
 * JabiruCMS 13: Laravel 13 and PHP 8.5

## AsgardCMS, not released
 * [ADDED] Laravel 5.6 compatibility

## v3.6.1
 * [CHANGED] Fixed issue with incorrect binding to the laravel-modules Repository class

## v3.5.1
 * [CHANGED] Fixing issue with ThemeManager caused when a theme name has the same name as project name

## v3.2.0
 * [CHANGED] Generating the new listener on the <code>LoadingBackendTranslations</code> hook to send translations to VueJS

## v3.0.0
 * [CHANGED] Using correct version number on module detail view
 * [CHANGED] The modules menu item weight has been changed to <code>30</code>.
 * [CHANGED] The themes menu item weight has been changed to <code>40</code>.

## v2.6.0
 * [CHANGED] Read core module version from the AsgardCms class other modules keep same logic (<code>version</code> key in <code>module.json</code>)

## v2.5.0
 * [ADDED] Module scaffold command now also generates form requests
 * [CHANGED] Using the @push js stacks over the scripts section
 * [CHANGED] Using the @push css stacks over the styles section
 * [CHANGED] Register module migrations by default to ease testing in service provider
 * [CHANGED] SidebarExtender class has been removed in favor of new Sidebar event handlers
 * [CHANGED] Register the sidebar event handler in service provider
 * [CHANGED] Sidebar is now loaded via the <code>BuildingSidebar</code> hook
 * [REMOVED] Removing ckeditor from the default scaffolded views, now included via <code>EditorIsRendering</code> hook

## v2.4.0
 * [ADDED] Add the ability to set custom stubs folder used by generated modules

## v2.0.0
 * [ADDED] Laravel 5.4 compatibility
 * [ADDED] Ability to add unreleased items in module changelog, by suffixing version with <code></code>
 * [ADDED] Protecting api routes with api admin middleware
 * [CHANGED] Using new more flexible way of handle permissions via middleware
 * [CHANGED] Module names can have a dash in them, for instance <code>module-name</code>
 * [CHANGED] Adding the scaffolded module name to the .gitignore file so that it can be committed
 * [CHANGED] Adding the scaffolded theme name to .gitignore file so that it can be committed
 * [REMOVED] Remove laracasts/flash dependency from controller stub

## v1.16.0
 * [CHANGED] Use <code>$router</code> variable in routes file
 * [CHANGED] Use <code>$router</code> variable in routes stub file for module scaffolding

## v1.15.1
 * [CHANGED] Use singular class name for model bindings in routes scaffolding

## v1.15.0
 * [ADDED] Adding symfony/yaml dependency
 * [CHANGED] Use new middleware for permissions on module resource route scaffold stub

## v1.14.0
 * [CHANGED] Remove unneeded icheck toggles for hidden input on view stubs
 * [CHANGED] Removed 'More Coming Soon' message
 * [CHANGED] Removed the inclusing of old iCheck styles

## v1.13.1
 * [CHANGED] Renaming the basic generated view to default

## v1.13.0
 * [ADDED] Reset button on the create and edit view stubs

## v1.12.0
 * [CHANGED] Removed language files, they are now in the translation module

## v1.11.0
 * [CHANGED] Using the new index template in scaffold
 * [CHANGED] Using manual routes over the resource helper in scaffold

## v1.10.0
 * [CHANGED] Removed Menu module as a dependency

## v1.9.0
 * [ADDED] Added Russian translations
 * [CHANGED] Fixing case sensitive issue

## v1.8.0
 * [ADDED] Chinese Simplified language

## v1.7.0
 * [ADDED] Dutch and Portuguese language

## v1.6.1
 * [CHANGED] Update eloquent-entity-translation.stub, fixing the translations table name in model

## v1.6.0
 * [CHANGED] Using the core messages rather than generating for every module

## v1.5.0
 * [CHANGED] Added sidebar title as translatable text in generated modules
 * [CHANGED] Remove facade usage in generated modules

## v1.4.2
 * [CHANGED] Use the <code>anticipate()</code> method instead of <code>choice()</code>

## v1.4.1
 * [CHANGED] Hardcoded the entity type to Eloquent. Due to broken Question class from Symfony

## v1.4.0
 * [ADDED] Theme can now be managed from UI
 * [ADDED] Theme assets can be be published from UI

## v1.3.0
 * [CHANGED] Set module order to 1 in <code>module.json</code>
 * [CHANGED] Refactor to only read & write <code>module.json</code> once

## v1.2.1
 * [CHANGED] Return empty menu instance on generation of module with no entities

## v1.2.0
 * [CHANGED] Remove the v from the version column to sort properly

## v1.1.0
 * [CHANGED] Generated migrations now have the table engine specified

## v1.0.11
 * [CHANGED] Fixed case sensitive issue

## v1.0.10
 * [ADDED] Adding a theme scaffold command, you can use it with <code>php artisan asgard:theme:scaffold</code>
 * [CHANGED] Added protection on the module scaffold command for the vendor/name structure

## v1.0.9
 * [CHANGED] Use the new Laravel-Sidebar api on the generated modules

## v1.0.8
 * [ADDED] Using new sidebar extender class
 * [CHANGED] Updating the module generator to generate a SidebarExtender class
 * [REMOVED] Old SidebarViewComposer

## v1.0.7
 * [CHANGED] Use cleaner version getter in module show view
 * [CHANGED] Check if changelog isn't an empty array on the module show view

## v1.0.6
 * [CHANGED] Fixing alignements in composer.json file
 * [CHANGED] Fixing alignements in module.json file
 * [CHANGED] Module scaffold now requires stable version of core module
 * [CHANGED] Module scaffold now requires version 3.1 of orchestra/testbench

## v1.0.5
 * [CHANGED] Add the module version in a separate column so that it can be ordered & filtered
 * [CHANGED] Use the <code>route</code> function helpers

## v1.0.4
 * [CHANGED] No escaping on the changelog lines to display code blocks

## v1.0.3
 * [CHANGED] Limit the amount of versions displayed to 5 last versions

## v1.0.2
 * [CHANGED] Worked around the empty value not being alowed in Laravel 5.1
 * [CHANGED] Fixing the bug of migration files having the same timestamp
 * [CHANGED] Cleaning up the questions display in CLI based on new Command class in Laravel 5.1
