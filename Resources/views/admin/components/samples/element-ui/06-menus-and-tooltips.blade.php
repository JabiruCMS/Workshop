<div class="reference-row">
    <el-dropdown>
        <el-button type="primary">Actions <i class="el-icon-caret-bottom el-icon--right"></i></el-button>
        <el-dropdown-menu slot="dropdown">
            <el-dropdown-item>Mark as online</el-dropdown-item>
            <el-dropdown-item>Mark as offline</el-dropdown-item>
            <el-dropdown-item divided disabled>Disabled item</el-dropdown-item>
        </el-dropdown-menu>
    </el-dropdown>
    <el-tooltip content="An Element UI tooltip" placement="top">
        <el-button>Hover for a tooltip</el-button>
    </el-tooltip>
</div>
<el-breadcrumb separator="/" style="margin-top: 12px">
    <el-breadcrumb-item><a href="#">Home</a></el-breadcrumb-item>
    <el-breadcrumb-item><a href="#">Pages</a></el-breadcrumb-item>
    <el-breadcrumb-item>Edit page</el-breadcrumb-item>
</el-breadcrumb>
