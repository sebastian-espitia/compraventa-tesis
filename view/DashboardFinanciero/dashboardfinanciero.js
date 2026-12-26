var emp_id = $('#EMP_IDx').val();
var suc_id = $('#SUC_IDx').val();

function formatomoneda(v){
    return '$ '+parseFloat(v||0).toLocaleString('es-CO',{minimumFractionDigits:2,maximumFractionDigits:2});
}

function badgeriesgo(riesgo){
    var clase = riesgo=='Alto' ? 'bg-danger' : (riesgo=='Medio' ? 'bg-warning' : 'bg-success');
    return '<span class="badge '+clase+'">'+riesgo+'</span>';
}

function colorbanda(banda){
    if(banda=='Saludable') return '#0ab39c';
    if(banda=='En Alerta') return '#f7b84b';
    if(banda=='Critico') return '#f06548';
    return '#878a99';
}

function claseBadgeBanda(banda){
    if(banda=='Saludable') return 'tms-badge-saludable';
    if(banda=='En Alerta') return 'tms-badge-alerta';
    if(banda=='Critico') return 'tms-badge-critico';
    return 'bg-secondary';
}

function animarNumero($el, valorFinal, prefijo){
    var inicio = 0;
    var duracion = 900;
    var t0 = null;
    function paso(ts){
        if(!t0) t0 = ts;
        var progreso = Math.min(1, (ts - t0) / duracion);
        var actual = inicio + (valorFinal - inicio) * progreso;
        $el.text(prefijo + actual.toLocaleString('es-CO',{minimumFractionDigits:2,maximumFractionDigits:2}));
        if(progreso < 1) requestAnimationFrame(paso);
    }
    requestAnimationFrame(paso);
}

/* Indice de Salud Financiera: unifica Diagnostico + Flujo de Caja + Metas + Prediccion */
$.post("../../controller/saludfinanciera.php?op=calcular",{emp_id:emp_id,suc_id:suc_id},function(data){
    data = JSON.parse(data);

    if(data.score===null){
        $('#salud_valor_num').text('N/D');
        $('#salud_banda_badge').text(data.mensaje).removeClass().addClass('badge mt-2 fs-13 bg-secondary');
        return;
    }

    $('#salud_valor_num').text(data.score);
    $('#salud_banda_badge').text(data.banda).removeClass().addClass('badge mt-2 fs-13 '+claseBadgeBanda(data.banda));

    var color = colorbanda(data.banda);
    var gaugeCanvas = document.getElementById('grafsaludfinanciera');

    new Chart(gaugeCanvas, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [data.score, 100-data.score],
                backgroundColor: [color, 'rgba(120,120,120,.12)'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '78%',
            plugins: { legend: { display:false }, tooltip: { enabled:false } },
            animation: { animateRotate: true, duration: 900 }
        }
    });

    var html = '';
    Object.keys(data.componentes).forEach(function(nombre){
        var c = data.componentes[nombre];
        html += '<div class="d-flex justify-content-between mb-1"><span>'+nombre+'</span><span>'+c.valor.toFixed(0)+'/100</span></div>';
    });
    $('#salud_detalle_wrapper').html(html);
});

/* Flujo de Caja Historico: barras de ingresos/egresos + linea de saldo acumulado */
$.ajax({
    url:"../../controller/flujocaja.php?op=grafico",
    method: "POST",
    data: {suc_id:suc_id},
    success: function(data){
        data = JSON.parse(data);

        var n = data.labels.length;
        animarNumero($('#kpi_saldo_acum'), n>0 ? data.saldo_acum[n-1] : 0, '$ ');
        animarNumero($('#kpi_ingresos'), n>0 ? data.ingresos[n-1] : 0, '$ ');
        animarNumero($('#kpi_egresos'), n>0 ? data.egresos[n-1] : 0, '$ ');

        var isChart = document.getElementById("grafflujohist");
        var chartColors = getChartColorsArray("grafflujohist");

        new Chart(isChart, {
            data: {
                labels: data.labels,
                datasets: [
                    { type: "bar", label: "Ingresos", backgroundColor: chartColors[0], data: data.ingresos, order: 2 },
                    { type: "bar", label: "Egresos", backgroundColor: chartColors[1], data: data.egresos, order: 2 },
                    { type: "line", label: "Saldo Acumulado", borderColor: chartColors[2], backgroundColor: chartColors[2], data: data.saldo_acum, fill: false, tension: 0.35, order: 1, yAxisID: "y" }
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
});

/* Gastos por categoria */
$.post("../../controller/gasto.php?op=grafico",{suc_id:suc_id},function(data){
    data = JSON.parse(data);

    if(data.categorias.length==0){
        $('#gastocategoria_vacio').show();
        return;
    }

    var isChart = document.getElementById("grafgastocategoria");

    new Chart(isChart, {
        type: "bar",
        data: {
            labels: data.categorias,
            datasets: [{
                label: "Total gastado",
                data: data.totales,
                backgroundColor: "#7A2048",
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: "y",
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 900, easing: "easeOutQuart" },
            plugins: { legend: { display:false } }
        }
    });
});

/* Avance de metas financieras */
$.post("../../controller/metafinanciera.php?op=grafico",{emp_id:emp_id},function(data){
    data = JSON.parse(data);

    if(data.labels.length==0){
        $('#metas_vacio').show();
        return;
    }

    var isChart = document.getElementById("grafmetas");

    new Chart(isChart, {
        type: "bar",
        data: {
            labels: data.labels,
            datasets: [{
                label: "% de avance",
                data: data.avance,
                backgroundColor: data.avance.map(function(v){ return v>=100 ? "#0ab39c" : (v>=50 ? "#7A2048" : "#f7b84b"); }),
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 900, easing: "easeOutQuart" },
            scales: { y: { min:0, max:100, ticks: { callback: function(v){ return v+"%"; } } } },
            plugins: { legend: { display:false } }
        }
    });
});

$.post("../../controller/prediccion.php?op=ultima",{emp_id:emp_id},function(data){
    data = JSON.parse(data);

    if(data.length==0){
        $('#proyeccion_wrapper').html('<p class="text-muted mb-0">Aún no se ha generado ninguna proyección.</p>');
        $('#kpi_riesgo').text('N/D');
        return;
    }

    var esperado = data.filter(function(p){ return p.PRED_ESCENARIO=='Esperado'; });
    var riesgo = esperado.length>0 ? esperado[esperado.length-1].PRED_NIVEL_RIESGO : data[0].PRED_NIVEL_RIESGO;

    $('#kpi_riesgo').html(badgeriesgo(riesgo));

    var porEscenario = {};
    data.forEach(function(p){
        if(!porEscenario[p.PRED_ESCENARIO]) porEscenario[p.PRED_ESCENARIO]=[];
        porEscenario[p.PRED_ESCENARIO].push(p);
    });

    var orden = ['Conservador','Esperado','Favorable'];
    var pintar = function(quiebre){
        var html = '';
        orden.forEach(function(esc){
            if(!porEscenario[esc]) return;
            var lista = porEscenario[esc];
            var ultimo = lista[lista.length-1];
            var q = quiebre && quiebre[esc];
            var lineaQ = quiebre ? (q ? '<div class="small text-danger">Punto de quiebre: <b>'+q+'</b></div>' : '<div class="small text-muted">Sin punto de quiebre en el horizonte</div>') : '';
            html += '<div class="mb-2"><b>'+esc+'</b>: saldo proyectado '+formatomoneda(ultimo.PRED_SALDO_PROY)+' '+badgeriesgo(ultimo.PRED_NIVEL_RIESGO)+lineaQ+'</div>';
        });
        $('#proyeccion_wrapper').html(html);
    };
    pintar(null);
    $.post("../../controller/prediccion.php?op=quiebre",{emp_id:emp_id,suc_id:suc_id},function(q){
        try{ pintar(JSON.parse(q)); }catch(err){ /* si falla se conserva la vista sin quiebre */ }
    });
});

/* Alertas y Recomendaciones: motor de reglas (no depende de la API de IA) */
function claseAlerta(nivel){
    if(nivel=='danger') return 'alert-danger';
    if(nivel=='warning') return 'alert-warning';
    if(nivel=='success') return 'alert-success';
    return 'alert-primary';
}
function iconoAlerta(nivel){
    if(nivel=='danger') return 'ri-alert-line';
    if(nivel=='warning') return 'ri-error-warning-line';
    if(nivel=='success') return 'ri-checkbox-circle-line';
    return 'ri-information-line';
}
$.post("../../controller/alertasfinancieras.php?op=listar",{emp_id:emp_id,suc_id:suc_id},function(data){
    data = JSON.parse(data);
    var html = '';
    data.forEach(function(a){
        html += '<div class="alert '+claseAlerta(a.nivel)+' mb-2" role="alert">'+
            '<i class="'+iconoAlerta(a.nivel)+' align-middle me-2"></i>'+a.mensaje+
            '</div>';
    });
    $('#alertas_wrapper').html(html);
});
