var emp_id = $('#EMP_IDx').val();
var suc_id = $('#SUC_IDx').val();
var saldo_actual_caja = null;

function init(){
    $("#mantenimiento_form").on("submit",function(e){
        guardaryeditar(e);
    });

    /* TODO: Trae el saldo acumulado real de Flujo de Caja para poder usarlo como sugerencia (cruce entre modulos) */
    $.post("../../controller/flujocaja.php?op=grafico",{suc_id:suc_id},function(data){
        data = JSON.parse(data);
        var n = data.saldo_acum.length;
        if(n>0){
            saldo_actual_caja = data.saldo_acum[n-1];
            $('#btnusarsaldo').text('Usar saldo acumulado actual de Flujo de Caja: $'+parseFloat(saldo_actual_caja).toLocaleString('es-CO',{minimumFractionDigits:2}));
        }
    });
}

$(document).on('click','#btnusarsaldo',function(){
    if(saldo_actual_caja!==null){
        $('#meta_monto_actual').val(saldo_actual_caja.toFixed(2));
    }
});

function guardaryeditar(e){
    e.preventDefault();
    var formData = new FormData($("#mantenimiento_form")[0]);
    formData.append('emp_id',$('#EMP_IDx').val());
    $.ajax({
        url:"../../controller/metafinanciera.php?op=guardaryeditar",
        type:"POST",
        data:formData,
        contentType:false,
        processData:false,
        success:function(data){
            $('#table_data').DataTable().ajax.reload();
            $('#modalmantenimiento').modal('hide');
            swal.fire({
                title:'Meta Financiera',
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
            url:"../../controller/metafinanciera.php?op=listar",
            type:"post",
            data:{emp_id:emp_id}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo":true,
        "iDisplayLength": 10,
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

function editar(meta_id){
    $.post("../../controller/metafinanciera.php?op=mostrar",{meta_id:meta_id},function(data){
        data=JSON.parse(data);
        $('#meta_id').val(data.META_ID);
        $('#meta_tipo').val(data.META_TIPO);
        $('#meta_descrip').val(data.META_DESCRIP);
        $('#meta_monto_objetivo').val(data.META_MONTO_OBJETIVO);
        $('#meta_monto_actual').val(data.META_MONTO_ACTUAL);
        $('#meta_fecha_inicio').val(data.META_FECHA_INICIO ? data.META_FECHA_INICIO.substring(0,10) : '');
        $('#meta_fecha_limite').val(data.META_FECHA_LIMITE ? data.META_FECHA_LIMITE.substring(0,10) : '');
        $('#meta_estado').val(data.META_ESTADO);
    });
    $('#wrapper_estado').show();
    $('#lbltitulo').html('Editar Registro');
    $('#modalmantenimiento').modal('show')
}

function eliminar(meta_id){
    swal.fire({
        title:"Eliminar!",
        text:"Desea Eliminar el Registro?",
        icon: "error",
        confirmButtonText : "Si",
        showCancelButton : true,
        cancelButtonText: "No",
    }).then((result)=>{
        if (result.value){
            $.post("../../controller/metafinanciera.php?op=eliminar",{meta_id:meta_id},function(data){
                console.log(data);
            });

            $('#table_data').DataTable().ajax.reload();

            swal.fire({
                title:'Meta Financiera',
                text: 'Registro Eliminado',
                icon: 'success'
            });
        }
    });
}

$(document).on("click","#btnnuevo",function(){
    $('#meta_id').val('');
    $('#lbltitulo').html('Nueva Meta');
    $("#mantenimiento_form")[0].reset();
    $('#wrapper_estado').hide();
    $('#modalmantenimiento').modal('show');
});

init();
