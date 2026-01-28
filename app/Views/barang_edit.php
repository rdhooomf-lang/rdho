<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
            <div class="col-sm-6">
                    <h1>Barang</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard">Home</a></li>
                        <li class="breadcrumb-item active">Barang</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Barang</h3>

                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="card-body">
                <input type="hidden" name="id" value="<?= $barang['kode_barang'] ?>" />
                    <div class="form-group">
                        <label for="kode_barang">Kode Barang</label>
                        <input type="text" class="form-control" id="kode_barang" name="kode_barang" value="<?= $barang['kode_barang'] ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select name="id_kategori" id="id_kategori" class="form-control" >
                            <?php foreach ($kategori as $k) : 
                                if($k['id_kategori']==$barang['id_kategori']){
                                ?>
                                <option value="<?= $k['id_kategori'] ?>" selected><?= $k['nama_kategori'] ?></option>
                                <?php }else{  ?>
                                <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                            <?php }
                                    endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang"  value="<?= $barang['nama_barang'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="gambar">Gambar Barang</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept=".jpg,.jpeg"><br>
                        <img width="150px" class="img-thumbnail" src="<?= base_url() . "/file_gambar/" . $barang['gambar']; ?>">
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
            <!-- /.card-footer-->
        </div>
        <!-- /.card -->

    </section>
    <!-- /.content -->
</div>

  <!-- /.content-wrapper -->
   <div id="confirm-dialog" class="modal" tabindex="-1" role="dialog">
<div class="modal-dialog" role="document">
 <div class="modal-content">
<div class="modal-body">
 <h2 class="h2">Anda yakin?</h2>
<p>Data akan dihapus</p>
 </div>
 <div class="modal-footer">
 <a href="#" role="button" id="delete-button" class="btn btn-danger">Delete</a>
 <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
 </div>
 </div>
 </div>
</div>
<script>
function confirmToDelete(el){
 $("#delete-button").attr("href", el.dataset.href);
 $("#confirm-dialog").modal('show');
}
</script>