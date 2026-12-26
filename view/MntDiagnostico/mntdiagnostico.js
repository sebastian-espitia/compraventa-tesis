var emp_id = $('#EMP_IDx').val();

function init(){
    $("#mantenimiento_form").on("submit",function(e){
        guardaryeditar(e);
    });
}

function guardaryeditar(e){
    e.preventDefault();
    var formData = new FormData($("#mantenimiento_form")[0]);
    formData.append('emp_id',$('#EMP_IDx').val());
    $.ajax({
        url:"../../controller/diagnostico.php?op=guardaryeditar",
        type:"POST",
        data:formData,
        contentType:false,
        processData:false,
        success:function(data){
            $('#table_data').DataTable().ajax.reload();
            $('#modalmantenimiento').modal('hide');
            swal.fire({
                title:'Diagnostico',
                text: 'Registro Confirmado',
                icon: 'success'
            });
        }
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
            url:"../../controller/diagnostico.php?op=listar",
            type:"post",
            data:{emp_id:emp_id}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo":true,
        "iDisplayLength": 10,
        "order": [[ 7, "desc" ]],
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

function editar(diag_id){
    $.post("../../controller/diagnostico.php?op=mostrar",{diag_id:diag_id},function(data){
        data=JSON.parse(data);
        $('#diag_id').val(data.DIAG_ID);
        $('#diag_lleva_registro').val(data.DIAG_LLEVA_REGISTRO);
        $('#diag_usa_cta_banco').val(data.DIAG_USA_CTA_BANCO);
        $('#diag_separa_finanzas').val(data.DIAG_SEPARA_FINANZAS);
        $('#diag_acceso_credito').val(data.DIAG_ACCESO_CREDITO);
        $('#diag_conoce_costos').val(data.DIAG_CONOCE_COSTOS);
        $('#diag_dificultad_ppal').val(data.DIAG_DIFICULTAD_PPAL);
        $('#diag_observaciones').val(data.DIAG_OBSERVACIONES);
        $('#diag_nivel_digitalizacion').val(data.DIAG_NIVEL_DIGITALIZACION);
        $('#diag_maneja_inventario').val(data.DIAG_MANEJA_INVENTARIO);
        $('#diag_registra_pedidos').val(data.DIAG_REGISTRA_PEDIDOS);
        $('#diag_herramienta_actual').val(data.DIAG_HERRAMIENTA_ACTUAL);
    });
    $('#lbltitulo').html('Editar Registro');
    $('#modalmantenimiento').modal('show')
}

function eliminar(diag_id){
    swal.fire({
        title:"Eliminar!",
        text:"Desea Eliminar el Registro?",
        icon: "error",
        confirmButtonText : "Si",
        showCancelButton : true,
        cancelButtonText: "No",
    }).then((result)=>{
        if (result.value){
            $.post("../../controller/diagnostico.php?op=eliminar",{diag_id:diag_id},function(data){
                console.log(data);
            });

            $('#table_data').DataTable().ajax.reload();

            swal.fire({
                title:'Diagnostico',
                text: 'Registro Eliminado',
                icon: 'success'
            });
        }
    });
}

$(document).on("click","#btnnuevo",function(){
    $('#diag_id').val('');
    $('#lbltitulo').html('Nuevo Diagnostico');
    $("#mantenimiento_form")[0].reset();
    $('#modalmantenimiento').modal('show');
});

init();
