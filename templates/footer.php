</div></div>
<footer class="sticky-footer bg-white"><div class="container my-auto"><div class="copyright text-center my-auto">
<span>Copyright &copy; ZieBukuTamu 2024</span></div></div></footer></div></div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function(){
  $('#dataTable').DataTable();
  setTimeout(function(){ $(".alert").fadeTo(500,0).slideUp(500,function(){ $(this).remove(); }); }, 4000);
});
$('#gantiPassword').on('show.bs.modal', function(ev){ $(this).find('#id_user').val($(ev.relatedTarget).data('id')); });
</script></body></html>
