<?php
/*
 * Los estilos criticos de posicion (fixed, esquina inferior derecha, oculto
 * por defecto) van EN LINEA aqui abajo, no solo en custom.min.css. Es
 * intencional: asi el widget queda bien posicionado sin importar si el
 * navegador cargo una copia vieja/cacheada de la hoja de estilos, o si por
 * algun motivo esta pagina en particular no la aplico. Lo que SI depende de
 * custom.min.css son los detalles visuales (colores, animaciones, sombras),
 * que si fallan simplemente se ve mas simple, pero nunca "roto".
 */
?>
<div id="tms-chatia-bubble" style="position:fixed;right:30px;bottom:100px;z-index:99998;max-width:230px;background:#fff;color:#2b1420;font-size:12.5px;font-weight:600;padding:10px 14px;border-radius:14px 14px 4px 14px;box-shadow:0 8px 20px rgba(0,0,0,.18);display:none;">
    ¡Hola! 👋 Soy tu asistente financiero con IA. Pregúntame lo que quieras sobre tu negocio.
</div>

<button type="button" id="tms-chatia-toggle" title="Asistente Financiero IA" style="position:fixed;right:26px;bottom:26px;z-index:99999;width:64px;height:64px;border-radius:50%;background:#7A2048;color:#fff;border:3px solid #fff;box-shadow:0 8px 24px rgba(122,32,72,.45);font-size:27px;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0;">
    <span class="tms-ia-tag" style="position:absolute;top:-6px;left:-10px;background:#0ab39c;color:#fff;font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:20px;border:2px solid #fff;">IA</span>
    <i class="ri-robot-2-line"></i>
</button>

<div id="tms-chatia-panel" style="position:fixed;right:26px;bottom:100px;z-index:99999;width:380px;max-width:calc(100vw - 32px);height:500px;max-height:calc(100vh - 140px);background:#fff;border-radius:18px;box-shadow:0 20px 56px rgba(0,0,0,.3);display:none;flex-direction:column;overflow:hidden;border:1px solid rgba(0,0,0,.08);">
    <div id="tms-chatia-header" style="background:#7A2048;color:#fff;padding:14px 16px;display:flex;align-items:center;gap:10px;flex:0 0 auto;">
        <div id="tms-chatia-avatar" style="width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0;"><i class="ri-robot-2-line"></i></div>
        <div style="flex:1 1 auto;">
            <div><strong>Asistente Financiero IA</strong></div>
            <div id="tms-chatia-status" style="display:flex;align-items:center;gap:5px;font-size:11px;opacity:.9;"><span class="dot" style="width:7px;height:7px;border-radius:50%;background:#4ade80;display:inline-block;"></span> En línea · explica tus datos</div>
        </div>
        <button type="button" class="btn-close btn-close-white" id="tms-chatia-close" aria-label="Cerrar"></button>
    </div>
    <div id="tms-chatia-messages" style="flex:1 1 auto;overflow-y:auto;padding:14px;background:#f8f7f9;"></div>
    <div id="tms-chatia-disclaimer" style="font-size:10px;color:#8a8a8a;padding:6px 12px 0 12px;background:#f8f7f9;text-align:center;flex:0 0 auto;">
        Explica la información que ya registraste y calculaste en el sistema. No reemplaza la asesoría de un profesional financiero o contable certificado.
    </div>
    <div id="tms-chatia-footer" style="padding:10px;border-top:1px solid rgba(0,0,0,.08);background:#fff;flex:0 0 auto;">
        <form id="tms-chatia-form" class="d-flex gap-2">
            <input type="text" id="tms-chatia-input" class="form-control form-control-sm" placeholder="Pregunta algo sobre tus finanzas..." autocomplete="off" required/>
            <button type="submit" class="btn btn-primary btn-sm"><i class="ri-send-plane-2-fill"></i></button>
        </form>
    </div>
</div>

<script type="text/javascript" src="../html/chatia.js"></script>
