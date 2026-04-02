Dropzone.autoDiscover=false;
let token = $('meta[name="csrf-token"]').attr('content');
$(function(){
    var myDropzone = new Dropzone("div#dropzoneDragArea",{
        paramName:"file",
        url:"{{ url('/storeimage') }}",
        previewContainer:'div.dropzone-previews',
        addRemoveLinks:true,
        autoProcessQueue:false,
        uploadMultiple:false,
        parallelUploads:1,
        maxFile:1,
        params:{
            _token:token
        },
        init:function(){
            var myDropzone=this;
            //form submission code goes here
            // $("form[name='cform']").submit(function(event){
            //     event.preventDefault();
            //     URL = $("#cform").attr('action');
            //     formData=$("#cform").serialize();
            //     $.ajax({
            //         type:'POST',
            //         url:URL,
            //         data:formData,
            //         success:function(result){
            //             if(result.status == "success"){
            //                 var bookid=result.id;
            //                 $("#bookid").val(bookid);
            //                 myDropzone.processQueue();
            //             }else{
            //                 console.log("error");
            //             }
            //         }
            //     })
            // });
            this.on('sending',function(file,xhr,formData){
                // let userid=document.getElementById('userid').value;
                // formData.append('bookid',bookid);
            });
            this.on("success",function(file,response){
                $('#form')[0].reset();
                $('.dropzone-previews').empty();
            });
            this.on("queuecomplete",function(){

            });
            this.on("sendingmultiple",function(){

            });
            this.on("successmultiple",function(file,response){

            });
            this.on("errormultiple",function(file,response){

            });
        }
    });
});