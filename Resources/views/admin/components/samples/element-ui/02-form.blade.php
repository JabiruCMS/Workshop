<el-form label-width="140px" style="max-width: 640px">
    <el-form-item label="Title">
        <el-input value="Home page" placeholder="Title of the page"></el-input>
    </el-form-item>
    <el-form-item label="With an error" error="The slug field is required.">
        <el-input value="" placeholder="Slug"></el-input>
    </el-form-item>
    <el-form-item label="Search">
        <el-input value="" prefix-icon="el-icon-search" placeholder="Search"></el-input>
    </el-form-item>
    <el-form-item label="Select">
        <el-select value="page" placeholder="Template">
            <el-option label="Default page" value="page"></el-option>
            <el-option label="Home page" value="home"></el-option>
        </el-select>
    </el-form-item>
    <el-form-item label="Date">
        <el-date-picker type="date" value="" placeholder="Pick a day"></el-date-picker>
    </el-form-item>
    <el-form-item label="Switches">
        <el-switch :value="true"></el-switch>
        <el-switch :value="false"></el-switch>
        <el-switch :value="true" disabled></el-switch>
    </el-form-item>
    <el-form-item label="Checkboxes">
        <el-checkbox :value="true">Checked</el-checkbox>
        <el-checkbox :value="false">Unchecked</el-checkbox>
        <el-checkbox :value="true" disabled>Disabled</el-checkbox>
    </el-form-item>
    <el-form-item label="Radios">
        <el-radio value="a" label="a">Chosen</el-radio>
        <el-radio value="a" label="b">Not chosen</el-radio>
    </el-form-item>
    <el-form-item label="Disabled">
        <el-input value="Cannot be changed" disabled></el-input>
    </el-form-item>
    <el-form-item>
        <el-button type="primary">Save</el-button>
        <el-button>Cancel</el-button>
    </el-form-item>
</el-form>
