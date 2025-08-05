<div class="row">
    <div class="col-sm-5">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i>&nbsp;&nbsp;Add Notification

            </div>
            <div class="panel-body table-responsive">
                 <form class="form-horizontal form-groups-bordered validate" method="POST" action="<?= base_url('admin/notification/insert'); ?>">


                    <div class="form-group">
                        <label class="col-md-12" for="example-text">Notification</label>
                        <div class="col-sm-12">
                            <textarea type="text" class="form-control" name="notification" required></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-12" for="example-text">Notification Date</label>
                        <div class="col-sm-12">
                            <input class="form-control m-r-10" name="date" type="date" id="example-date-input" required />
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-info btn-sm btn-block btn-rounded">
                            <i class="fa fa-plus"></i>&nbsp;&nbsp;Add Notification
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-sm-7">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i>&nbsp;&nbsp;List Notification
            </div>
           <div class="panel-wrapper collapse in" aria-expanded="true">
    <div class="panel-body table-responsive">
        <table id="notificationTable" class="display nowrap" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th><div>Sr No.</div></th>
                    <th><div>Notification</div></th>
                    <th><div>Date</div></th>
                    <th><div>Options</div></th>
                </tr>
            </thead>
           <tbody>
    <?php
    $count = 1;
    foreach ($news as $row): ?>
        <tr>
            <td><?= $count++; ?></td>
            <td><?= htmlspecialchars($row['content']); ?></td>
            <td><?= htmlspecialchars($row['created_at']); ?></td>
            <td>
               <a href="<?= base_url('admin/notification/delete/' . $row['news_id']); ?>" 
   onclick="return confirm('Are you sure you want to delete this notification?');" 
   class="btn btn-danger btn-circle btn-xs" style="color:white">
    <i class="fa fa-times"></i>
</a>

            </td>
        </tr>
    <?php endforeach; ?>
</tbody>

        </table>
    </div>
</div>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#example23').DataTable({
            responsive: true
        });

        $('#notificationTable').DataTable({
            responsive: true,
            pageLength: 5,
            lengthChange: false,
            searching: true,
            ordering: true,
            info: true,
            autoWidth: false
        });
    });
</script>

