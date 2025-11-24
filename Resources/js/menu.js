$(document).ready(main);
var contador = 1;

function main(){
	$('.menu_bar').click(function(){

		if (contador == 1) {
			$('nav').animate({
				left: '0'
			});
			
			document.getElementById('idForm').style.display = 'none';
			contador = 0;
		}else{
			contador = 1;
			$('nav').animate({
				left: '-100%'
			});

			document.getElementById('idForm').style.display = 'block';

		}

	});
}
function cambiarColor(){
	var obtenerId = document.getElementById("")
}


