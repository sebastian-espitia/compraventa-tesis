(function(){
    var emp_id = $('#EMP_IDx').val();
    var suc_id = $('#SUC_IDx').val();
    var yaAbierto = false;

    var SUGERENCIAS = [
        '¿Cómo va mi flujo de caja este mes?',
        'Explícame mi Índice de Salud Financiera',
        '¿Qué meta debería priorizar?',
        '¿Cuál es mi mayor gasto?'
    ];

    function agregarMensaje(rol,texto){
        var clase = rol=='user' ? 'tms-msg-user' : 'tms-msg-assistant';
        var $fila = $('<div class="tms-msg-row tms-msg-row-'+rol+'"></div>');
        if(rol=='assistant'){
            $fila.append('<div class="tms-msg-avatar"><i class="ri-robot-2-line"></i></div>');
        }
        var $msg = $('<div class="tms-msg '+clase+'"></div>').text(texto);
        $fila.append($msg);
        $('#tms-chatia-messages').append($fila);
        $('#tms-chatia-messages').scrollTop($('#tms-chatia-messages')[0].scrollHeight);
        return $msg;
    }

    function mostrarEscribiendo(){
        var $fila = $('<div class="tms-msg-row tms-msg-row-assistant"></div>');
        $fila.append('<div class="tms-msg-avatar"><i class="ri-robot-2-line"></i></div>');
        var $msg = $('<div class="tms-msg tms-msg-assistant tms-msg-typing"><span></span><span></span><span></span></div>');
        $fila.append($msg);
        $('#tms-chatia-messages').append($fila);
        $('#tms-chatia-messages').scrollTop($('#tms-chatia-messages')[0].scrollHeight);
        return $fila;
    }

    function mostrarSugerencias(){
        var $box = $('<div id="tms-chatia-sugerencias"></div>');
        SUGERENCIAS.forEach(function(s){
            var $chip = $('<button type="button" class="tms-chip"></button>').text(s);
            $chip.on('click', function(){
                $('#tms-chatia-input').val(s);
                $('#tms-chatia-form').trigger('submit');
            });
            $box.append($chip);
        });
        $('#tms-chatia-messages').append($box);
    }

    function cargarHistorial(){
        $.post("../../controller/asistenteia.php?op=historial",{emp_id:emp_id},function(data){
            try{ data = JSON.parse(data); }catch(e){ data=[]; }
            if(data.length==0){
                agregarMensaje('assistant','¡Hola! Soy tu asistente financiero con IA. Puedo explicarte tu flujo de caja, tu Índice de Salud Financiera, tus metas o tus proyecciones. ¿En qué te ayudo?');
                mostrarSugerencias();
                return;
            }
            data.forEach(function(m){
                agregarMensaje(m.CHAT_ROL=='user' ? 'user' : 'assistant', m.CHAT_MENSAJE);
            });
        });
    }

    /* El mostrar/ocultar se hace escribiendo directamente el estilo inline
       (no solo una clase CSS): asi la visibilidad del panel NUNCA depende de
       que custom.min.css haya cargado/actualizado correctamente. La clase
       "show" se agrega ademas solo para la animacion, como mejora opcional. */
    function abrirPanel(){
        var panel = document.getElementById('tms-chatia-panel');
        panel.style.display = 'flex';
        $(panel).addClass('show');
        ocultarBurbuja();
        yaAbierto = true;
        setTimeout(function(){ $('#tms-chatia-input').focus(); }, 200);
    }

    function cerrarPanel(){
        var panel = document.getElementById('tms-chatia-panel');
        panel.style.display = 'none';
        $(panel).removeClass('show');
    }

    function ocultarBurbuja(){
        var bubble = document.getElementById('tms-chatia-bubble');
        bubble.style.display = 'none';
        $(bubble).removeClass('show');
    }

    function mostrarBurbuja(){
        var bubble = document.getElementById('tms-chatia-bubble');
        bubble.style.display = 'block';
        $(bubble).addClass('show');
    }

    $(document).on('click','#tms-chatia-toggle',function(){
        var panel = document.getElementById('tms-chatia-panel');
        if(panel.style.display === 'flex'){
            cerrarPanel();
        }else{
            abrirPanel();
        }
    });
    $(document).on('click','#tms-chatia-close',function(){
        cerrarPanel();
    });
    $(document).on('click','#tms-chatia-bubble',function(){
        abrirPanel();
    });

    $(document).on('submit','#tms-chatia-form',function(e){
        e.preventDefault();
        var pregunta = $('#tms-chatia-input').val();
        if(!pregunta) return;

        $('#tms-chatia-sugerencias').remove();
        agregarMensaje('user',pregunta);
        $('#tms-chatia-input').val('');
        var $typing = mostrarEscribiendo();

        $.post("../../controller/asistenteia.php?op=preguntar",{
            emp_id:emp_id,
            suc_id:suc_id,
            pregunta:pregunta
        },function(data){
            data = JSON.parse(data);
            $typing.remove();
            if(data.ok){
                agregarMensaje('assistant', data.respuesta);
            }else{
                agregarMensaje('assistant', data.mensaje);
            }
        }).fail(function(){
            $typing.remove();
            agregarMensaje('assistant', 'No se pudo conectar con el asistente. Intenta de nuevo en un momento.');
        });
    });

    $(document).ready(function(){
        /* Blindaje: mueve el boton, el globo y el panel a ser hijos directos de <body>.
           Asi, sin importar en que parte del layout los haya insertado PHP, ningun
           contenedor padre (con position/overflow/transform propios) puede alterar
           su posicion fija en pantalla. */
        $('body').append($('#tms-chatia-bubble'), $('#tms-chatia-toggle'), $('#tms-chatia-panel'));

        cargarHistorial();

        /* Globo de invitacion: aparece solo a los pocos segundos si nadie ha abierto el chat */
        setTimeout(function(){
            if(!yaAbierto){
                mostrarBurbuja();
                setTimeout(function(){
                    if(!yaAbierto) ocultarBurbuja();
                }, 6000);
            }
        }, 2500);
    });
})();
