
<?php
require_once __DIR__ . '/../../../app/core/bootstrap.php';

$title = 'Categories';

require __DIR__ . '/../../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Categories</h1>
</div>

<div class="split">

    <!-- Categories table -->
    <section class="card">

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Parent</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- Row format for the backend:
                    <tr>
                        <td>Name</td>
                        <td>Parent or —</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td>
                            <div class="actions">
                                <button type="button"
                                    class="btn btn-secondary btn-sm"
                                    data-edit
                                    data-id="ID"
                                    data-name="Name"
                                    data-parent=""
                                    data-active="1">
                                    Edit
                                </button>
                                <button type="button"
                                    class="btn btn-secondary btn-sm">
                                    Deactivate
                                </button>
                            </div>
                        </td>
                    </tr>
                    -->
                </tbody>
            </table>
        </div>

        <p class="empty" data-empty>No categories yet.</p>

    </section>

    <!-- Add/Edit category form -->
    <form class="card stack" method="post" data-category-form>

        <h2>Add category</h2>

        <input type="hidden" name="id">

        <label class="field">
            Name
            <input name="name" required>
        </label>

        <label class="field">
            Parent category
            <select name="parent_id" aria-label="None (top level)">
                <option value="">None (top level)</option>
            </select>
        </label>

        <label>
            <input type="checkbox" name="is_active" value="1" checked>
            Active
        </label>

        <div class="actions">
            <button class="btn">Save category</button>
            <button type="reset" class="btn btn-secondary">Clear</button>
        </div>

    </form>

</div>

<?php
require __DIR__ . '/../../../app/views/components/admin_footer.php';
?>
