<el-table stripe style="width: 100%" :data="[{id: 1, title: 'Home page', slug: 'home'}, {id: 2, title: 'About us', slug: 'about-us'}, {id: 3, title: 'Contact', slug: 'contact'}]">
    <el-table-column type="selection" width="55"></el-table-column>
    <el-table-column prop="id" label="Id" width="80" sortable></el-table-column>
    <el-table-column prop="title" label="Title" sortable></el-table-column>
    <el-table-column prop="slug" label="Slug"></el-table-column>
</el-table>
<div style="margin-top: 14px; overflow-x: auto">
    <el-pagination layout="total, prev, pager, next" :total="120" :page-size="10" :current-page="2" :pager-count="5"></el-pagination>
</div>
