
// Deshabilite los envíos de formularios si hay campos no válidos
(function () {
    'use strict';
    window.addEventListener('load', function () {
        // Get the forms we want to add validation styles to
        var forms = document.getElementsByClassName('needs-validation');
        // Loop over them and prevent submission
        var validation = Array.prototype.filter.call(forms, function (form) {
            form.addEventListener('submit', function (event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

/*Validamos imagen*/

function validateImageJS(event, input){
  var image = event.target.files[0];
  console.log('imagen', image);
  if(image["type"] !== "image/png" && image["type"] !== "image/jpeg" && image["type"] !== "image/gif"  ){
    fncNotie(3, "La imagen debe estar en formato JPG, JPEG, PNG o GIF.");
    return;
  }

  else if(image["size"] > 2000000){
    fncNotie(3, "La imagen no debe pesar más de 2MB.");
    return;
  }else{

    var data = new FileReader();
    data.readAsDataURL(image);
    $(data).on("load", function(event){
      var path = event.target.result;
      $("."+input).attr("src", path);
    })
  }
}
