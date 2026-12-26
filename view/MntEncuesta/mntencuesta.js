var emp_id = $('#EMP_IDx').val();

function init(){
    $("#encuesta_form").on("submit",function(e){
        guardar(e);
    });

    cargarresumen();
}

function guardar(e){
    e.preventDefault();
    var formData = new FormData($("#encuesta_form")[0]);
    formData.append('emp_id',emp_id);
    $.ajax({
        url:"../../controller/encuestausabilidad.php?op=guardar",
        type:"POST",
        data:formData,
        contentType:false,
        processData:false,
        success:function(data){
            data = JSON.parse(data);
            $("#encuesta_form")[0].reset();
            $('#table_data').DataTable().ajax.reload();
            cargarresumen();
            swal.fire({
                title:'Gracias por tu respuesta',
                text: 'Tu puntaje SUS fue '+data.score+' / 100 ('+data.interpretacion+')',
                icon: 'success'
            });
        }
    });
}

function resumenutilidad(r){
    var etiquetas = ['Me ayuda a decidir sobre mi negocio','Entiendo de donde salen los numeros','Tres escenarios son mas utiles que una cifra','Confiaria para decidir una compra o un pago'];
    var html = '';
    for(var i=1;i<=4;i++){
        var n = parseInt(r['N_U'+i]), a = parseInt(r['ACUERDO_U'+i]);
        if(!n) continue;
        html += '<div class="d-flex justify-content-between small mb-1"><span>U'+i+'. '+etiquetas[i-1]+'</span><b>'+a+' de '+n+' de acuerdo</b></div>';
    }
    if(html==='') return '';
    return '<hr class="my-2"><div class="small text-uppercase fw-semibold text-muted mb-1">Utilidad percibida (4 o 5 = de acuerdo)</div>'+html;
}

function cargarresumen(){
    $.post("../../controller/encuestausabilidad.php?op=resumen",{},function(data){
        data = JSON.parse(data);
        if(data.length==0 || data[0].TOTAL_RESPUESTAS==0){
            $('#resumen_wrapper').html('<p class="text-muted mb-0">Aun no hay respuestas registradas.</p>');
            return;
        }
        var r = data[0];
        $('#resumen_wrapper').html(
            '<div class="text-center mb-2">'+
            '<h1 class="display-5 mb-0">'+parseFloat(r.PROM_SUS_SCORE).toFixed(1)+'</h1>'+
            '<span class="badge bg-primary">'+r.INTERPRETACION+'</span>'+
            '</div>'+
            '<p class="text-muted text-center mb-0">Promedio de '+r.TOTAL_RESPUESTAS+' respuesta(s) SUS</p>'+
            resumenutilidad(r)
        );
    });
}

$(document).ready(function(){
    $('#table_data').DataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
        ],
        "ajax":{
            url:"../../controller/encuestausabilidad.php?op=listar",
            type:"post",
            data:{emp_id:emp_id}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo":true,
        "iDisplayLength": 10,
        "order": [[ 3, "desc" ]],
        "language": {
            "sProcessing":     "Procesando...",
            "sLengthMenu":     "Mostrar _MENU_ registros",
            "sZeroRecords":    "No se encontraron resultados",
            "sEmptyTable":     "Ningún dato disponible en esta tabla",
            "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix":    "",
            "sSearch":         "Buscar:",
            "sUrl":            "",
            "sInfoThousands":  ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":     "Último",
                "sNext":     "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }
        },
    });
});

function eliminar(encu_id){
    swal.fire({
        title:"Eliminar!",
        text:"Desea Eliminar el Registro?",
        icon: "error",
        confirmButtonText : "Si",
        showCancelButton : true,
        cancelButtonText: "No",
    }).then((result)=>{
        if (result.value){
            $.post("../../controller/encuestausabilidad.php?op=eliminar",{encu_id:encu_id},function(data){
                console.log(data);
            });

            $('#table_data').DataTable().ajax.reload();
            cargarresumen();

            swal.fire({
                title:'Encuesta',
                text: 'Registro Eliminado',
                icon: 'success'
            });
        }
    });
}

init();
