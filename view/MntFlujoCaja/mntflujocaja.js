var suc_id = $('#SUC_IDx').val();

function init(){
    $("#mantenimiento_form").on("submit",function(e){
        calcular(e);
    });

    cargargrafico();
}

function calcular(e){
    e.preventDefault();
    $.post("../../controller/flujocaja.php?op=calcular",{
        suc_id:suc_id,
        fluj_anio:$('#fluj_anio').val(),
        fluj_mes:$('#fluj_mes').val()
    },function(data){
        $('#table_data').DataTable().ajax.reload();
        $('#modalmantenimiento').modal('hide');
        cargargrafico();
        swal.fire({
            title:'Flujo de Caja',
            text: 'Periodo Calculado',
            icon: 'success'
        });
    });
}

function cargargrafico(){
    $.ajax({
        url:"../../controller/flujocaja.php?op=grafico",
        method: "POST",
        data: {suc_id:suc_id},
        success: function(data){
            data = JSON.parse(data);

            var isChart = document.getElementById("graffllujocaja");
            var chartColors = getChartColorsArray("graffllujocaja");

            if(window.flujoCajaChart){
                window.flujoCajaChart.destroy();
            }

            window.flujoCajaChart = new Chart(isChart, {
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            type: "bar",
                            label: "Ingresos",
                            backgroundColor: chartColors[0],
                            data: data.ingresos
                        },
                        {
                            type: "bar",
                            label: "Egresos",
                            backgroundColor: chartColors[1],
                            data: data.egresos
                        },
                        {
                            type: "line",
                            label: "Saldo Acumulado",
                            borderColor: chartColors[2],
                            backgroundColor: chartColors[2],
                            data: data.saldo_acum,
                            fill: false,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { labels: { font: { family: "Poppins" } } } },
                }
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
            url:"../../controller/flujocaja.php?op=listar",
            type:"post",
            data:{suc_id:suc_id}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo":true,
        "iDisplayLength": 12,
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

function eliminar(fluj_id){
    swal.fire({
        title:"Eliminar!",
        text:"Desea Eliminar el Registro?",
        icon: "error",
        confirmButtonText : "Si",
        showCancelButton : true,
        cancelButtonText: "No",
    }).then((result)=>{
        if (result.value){
            $.post("../../controller/flujocaja.php?op=eliminar",{fluj_id:fluj_id},function(data){
                console.log(data);
            });

            $('#table_data').DataTable().ajax.reload();
            cargargrafico();

            swal.fire({
                title:'Flujo de Caja',
                text: 'Registro Eliminado',
                icon: 'success'
            });
        }
    });
}

$(document).on("click","#btnnuevo",function(){
    $("#mantenimiento_form")[0].reset();
    $('#fluj_anio').val(new Date().getFullYear());
    $('#modalmantenimiento').modal('show');
});

init();
