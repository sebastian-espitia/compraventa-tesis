var emp_id = $('#EMP_IDx').val();
var suc_id = $('#SUC_IDx').val();

function init(){
    $("#generar_form").on("submit",function(e){
        generar(e);
    });
}

function generar(e){
    e.preventDefault();
    $.ajax({
        url:"../../controller/prediccion.php?op=generar",
        type:"POST",
        data:{
            emp_id:emp_id,
            suc_id:suc_id,
            horizonte_meses:$('#horizonte_meses').val(),
            escenario:$('#escenario').val()
        },
        success:function(data){
            data = JSON.parse(data);

            if(!data.ok){
                swal.fire({ title:'Faltan datos', text: data.mensaje, icon: 'warning' });
                return;
            }

            pintargrafico(data.proyecciones);
            $('#modelo_usado_badge').text('Modelo: '+data.modelo_usado).show();
            pintardetalle(data);
            $('#table_data').DataTable().ajax.reload();
            var hayAdv = data.advertencias && data.advertencias.length>0;
            swal.fire({
                title:'Proyeccion generada',
                text: hayAdv ? data.modelo_usado+' — con '+data.advertencias.length+' advertencia(s); revisalas debajo.' : data.modelo_usado,
                icon: hayAdv ? 'warning' : 'success'
            });
        }
    });
}

function fmtmetrica(v){
    return (v===null || v===undefined) ? '-' : parseFloat(v).toFixed(2);
}

function pintardetalle(data){
    var html = '';
    var micro = (data.modelo_usado||'').indexOf('Microservicio')===0;

    if(data.advertencias && data.advertencias.length>0){
        html += '<div class="alert alert-warning py-2 mb-2" role="alert"><b>Advertencias</b><ul class="mb-0 ps-3">';
        data.advertencias.forEach(function(a){ html += '<li>'+a+'</li>'; });
        html += '</ul></div>';
    }

    if(micro){
        html += '<p class="text-muted small mb-0">Proyeccion generada por el microservicio externo (no aplica validacion local).</p>';
    }else{
        html +=
            '<div class="table-responsive"><table class="table table-sm table-bordered mb-0">'+
            '<thead><tr><th>Serie</th><th>Modelo Ganador</th><th>MAE (validacion)</th><th>RMSE (validacion)</th></tr></thead>'+
            '<tbody>'+
            '<tr><td>Ingresos</td><td>'+data.modelo_ingresos+'</td><td>'+fmtmetrica(data.mae_ingresos)+'</td><td>'+fmtmetrica(data.rmse_ingresos)+'</td></tr>'+
            '<tr><td>Egresos</td><td>'+data.modelo_egresos+'</td><td>'+fmtmetrica(data.mae_egresos)+'</td><td>'+fmtmetrica(data.rmse_egresos)+'</td></tr>'+
            '</tbody></table></div>'+
            '<p class="text-muted small mt-1 mb-0">MAE/RMSE calculados dejando fuera los ultimos periodos como conjunto de prueba (validacion temporal), no sobre el pronostico futuro.</p>';
    }

    if(data.periodo_datos){
        html += '<p class="small mt-2 mb-0"><b>Periodo de datos usado:</b> '+data.periodo_datos+'</p>';
    }
    if(data.banda_ingresos!==null && data.banda_ingresos!==undefined && data.banda_egresos!==null && data.banda_egresos!==undefined){
        html += '<p class="small mb-0"><b>Ancho de los escenarios:</b> ingresos ±'+(data.banda_ingresos*100).toFixed(1)+' %, egresos ±'+(data.banda_egresos*100).toFixed(1)+' % (derivado del error de validacion de cada serie).</p>';
    }else if(!micro){
        html += '<p class="small mb-0"><b>Ancho de los escenarios:</b> ajuste fijo, porque la serie no se pudo validar.</p>';
    }
    if(data.punto_quiebre){
        html += '<p class="small mb-0"><span class="badge bg-danger">Punto de quiebre</span> El saldo acumulado proyectado se vuelve negativo en <b>'+data.punto_quiebre+'</b> en este escenario.</p>';
    }else{
        html += '<p class="small mb-0"><span class="badge bg-success">Sin punto de quiebre</span> El saldo acumulado proyectado se mantiene positivo durante todo el horizonte en este escenario.</p>';
    }
    $('#detalle_modelos_wrapper').html(html);
}

function pintargrafico(proyecciones){
    var labels=[], ingresos=[], egresos=[], saldos=[];
    proyecciones.forEach(function(p){
        labels.push(p.mes_proyectado);
        ingresos.push(p.ingreso_proy);
        egresos.push(p.egreso_proy);
        saldos.push(p.saldo_proy);
    });

    var isChart = document.getElementById("grafprediccion");
    var chartColors = getChartColorsArray("grafprediccion");

    if(window.prediccionChart){
        window.prediccionChart.destroy();
    }

    window.prediccionChart = new Chart(isChart, {
        data: {
            labels: labels,
            datasets: [
                { type: "bar", label: "Ingreso Proyectado", backgroundColor: chartColors[0], data: ingresos },
                { type: "bar", label: "Egreso Proyectado", backgroundColor: chartColors[1], data: egresos },
                { type: "line", label: "Saldo Proyectado", borderColor: chartColors[2], backgroundColor: chartColors[2], data: saldos, fill: false, tension: 0.3 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 900, easing: "easeOutQuart" },
            plugins: { legend: { labels: { font: { family: "Poppins" } } } },
        }
    });
}

/* Al entrar a la pagina, si ya existe una corrida previa, la pinta de una vez
   (usa el escenario Esperado si existe, o el primero disponible) en vez de
   dejar el grafico en blanco hasta que se genere una proyeccion nueva. */
function cargarUltimaProyeccion(){
    $.post("../../controller/prediccion.php?op=ultima",{emp_id:emp_id},function(data){
        data = JSON.parse(data);
        if(data.length==0) return;

        var esperado = data.filter(function(p){ return p.PRED_ESCENARIO=='Esperado'; });
        var lista = esperado.length>0 ? esperado : data;

        var proyecciones = lista.map(function(p){
            return {
                mes_proyectado: p.PRED_MES_PROYECTADO,
                ingreso_proy: parseFloat(p.PRED_INGRESO_PROY),
                egreso_proy: parseFloat(p.PRED_EGRESO_PROY),
                saldo_proy: parseFloat(p.PRED_SALDO_PROY)
            };
        });
        pintargrafico(proyecciones);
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
            url:"../../controller/prediccion.php?op=listar",
            type:"post",
            data:{emp_id:emp_id}
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo":true,
        "iDisplayLength": 10,
        "order": [[ 8, "desc" ]],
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

function eliminar(pred_id){
    swal.fire({
        title:"Eliminar!",
        text:"Desea Eliminar el Registro?",
        icon: "error",
        confirmButtonText : "Si",
        showCancelButton : true,
        cancelButtonText: "No",
    }).then((result)=>{
        if (result.value){
            $.post("../../controller/prediccion.php?op=eliminar",{pred_id:pred_id},function(data){
                console.log(data);
            });

            $('#table_data').DataTable().ajax.reload();

            swal.fire({
                title:'Proyeccion',
                text: 'Registro Eliminado',
                icon: 'success'
            });
        }
    });
}

init();
cargarUltimaProyeccion();
