 {{-- Modal xác nhận xóa --}}
 <div class="modal fade" id="confirmdelete" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <form id="delete-form-modal" action="" method="post">
                 @csrf
                 @method('DELETE')
                 <div class="modal-header">
                     <h5 class="modal-title" id="exampleModalLabel">Xác nhận xóa</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                 </div>
                 <div class="modal-body info">
                     Bạn có chắc chắn muốn xóa không?
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                     <button type="submit" class="btn btn-primary">Đồng ý</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
