<?php
/** modSaveState 1.0.0-beta1 | Andrea Pettirossi | metododisegno.com
 * MODX 3 Extra. Event: OnManagerPageBeforeRender.
 * UI only. Never submits, cancels or changes form data.
 */
if ($modx->event->name !== 'OnManagerPageBeforeRender') return;
$enabled = static function ($key) use ($modx) {
    return filter_var($modx->getOption('modsavestate.'.$key, null, true), FILTER_VALIDATE_BOOLEAN);
};
if (!$enabled('enabled')) return;
$types = [];
foreach (['resource','template','chunk','snippet','plugin'] as $type) {
    if ($enabled($type.'_enabled')) $types[] = $type;
}
$color = trim((string)$modx->getOption('modsavestate.saved_color', null, '#495057'));
if (!preg_match('/^#[a-fA-F0-9]{6}$/D', $color)) $color = '#495057';
$lang = strtolower(substr((string)$modx->getOption('manager_language', null, 'en'),0,2));
$labels = [
    'en'=>['Saved','Saving…'],
    'it'=>['Salvato','Salvataggio…'],
    'es'=>['Guardado','Guardando…']
];
$config = json_encode(['types'=>$types,'labels'=>$labels[$lang] ?? $labels['en'],'label'=>$enabled('saved_label')]);
$html = <<<'HTML'
<style>
#modx-abtn-save[data-ss="saved"] { background:__SS_COLOR__ !important; }
#modx-abtn-save[data-ss="saved"]:hover { background:#343a40 !important; }
#modx-abtn-save[data-ss="saving"] { background:#596978 !important; }
#modx-abtn-save[data-ss="error"] { background:#b42331 !important; }
#modx-abtn-save[data-ss] { min-width:78px; }
#modx-abtn-save[data-ss] .x-btn-text { color:white !important; }
#modx-abtn-save[data-ss="saving"] .x-btn-text:before {
 content:""; display:__SS_SPIN__; width:.75em; height:.75em; margin-right:6px;
 border:2px solid currentColor; border-right-color:transparent; border-radius:50%;
 vertical-align:-.1em; animation:ss-turn .8s linear infinite;
}
@keyframes ss-turn { to { transform:rotate(360deg) } }
@media (prefers-reduced-motion:reduce) {
 #modx-abtn-save[data-ss="saving"] .x-btn-text:before { animation:none }
}
</style>
<script>
(function(cfg){
 'use strict';
 function start() {
   let tries=0;
   function find() {
     const E=window.Ext, M=window.MODx;
     if(!E || !E.getCmp || !M || !M.request) return retry();
     const page=String(M.request.a || '').replace(/%2f/ig,'/').toLowerCase();
     const match=/^(?:resource|element\/(chunk|snippet|template|plugin))\/(create|update)$/.exec(page);
     if(!match || !cfg.types.includes(match[1] || 'resource')) return;
     const panel=E.getCmp('modx-panel-'+(match[1] || 'resource'));
     const btn=E.getCmp('modx-abtn-save');
     if(!panel || !panel.rendered || !btn || !btn.rendered) return retry();
     const root=panel.getEl().dom, el=btn.getEl().dom;
     if(el.hasAttribute('data-ss')) return;
     const form=panel.getForm(), save=btn.text || 'Save';
     const labels={saved:cfg.label?'✓ '+cfg.labels[0]:save,dirty:save,saving:cfg.labels[1],error:'! '+save};
     const pending=new Map(), editors=new WeakSet();
     let revision=0, submitted=0, uncertain=false, failed=false;
     function paint(state) {
       if(!el.isConnected || el.dataset.ss===state) return;
       el.dataset.ss=state;
       btn.setText(labels[state]);
     }
     el.dataset.ssVersion='1.0.0-beta1';
     const baseline=new WeakMap();
     // Element panels also emit delayed fieldChange notifications during setup.
     // Only filter redundant notifications while the saved view is untouched.
     let untouched=false, savedFields='';
     function fields(){
       return JSON.stringify(Array.from(root.querySelectorAll('input:not([type=hidden]),select,textarea'))
         .filter(n=>!n.closest('.ace_editor,.x-window') && n.name!=='syncsite')
         .map(n=>[n.id,n.value,n.checked]));
     }
     function userAction(){ untouched=false; }
     for(const name of ['pointerdown','keydown','paste','drop','beforeinput','wheel']){
       root.addEventListener(name,userAction,true);
     }
     function sameRecord(){
       if(!untouched || pending.size || el.dataset.ss!=='saved') return false;
       if(fields()!==savedFields) return false;
       return Array.from(root.querySelectorAll('.ace_editor')).every(node=>{
         const ed=node.env && node.env.editor;
         return !ed || !baseline.has(ed) || ed.getValue()===baseline.get(ed);
       });
     }
     function remember() {
       rememberContent();
       untouched=!!match[1];
       if(untouched) savedFields=fields();
       root.querySelectorAll('.ace_editor').forEach(node=>{
         const ed=node.env && node.env.editor;
         if(ed && ed.getValue) baseline.set(ed,ed.getValue());
       });
     }
     // Ext3 populates action.result before MODX reloads the returned record.
     // actioncomplete runs only AFTER the panel's success handlers.
     function loadingRecord(){
       for(const action of pending.keys()) if(action.result && action.result.success) return true;
       return false;
     }
     function changed() {
       if(loadingRecord()) return;
       revision++;
       if(!pending.size) paint('dirty');
     }
     paint(match[2]==='create' || M.request.reload || panel.warnUnsavedChanges ? 'dirty':'saved');
     // Native input is immediate. Ignore the synthetic textarea Ace uses for navigation.
     function input(e) {
       if(!e.isTrusted && sameRecord()) return;
       if(!e.target.closest('.ace_editor,.x-window') && e.target.name!=='syncsite') changed();
     }
     root.addEventListener('input',input,true);
     root.addEventListener('change',input,true);
     // MODX emits fieldChange even on keydown. Ext selection events cover
     // combos, checkboxes and other fields without native input events.
     panel.on('fieldChange',function(o){
       if(sameRecord()) return;
       if(!o || !o.field) { if(!pending.size) changed(); return; }
       if(o.field.name==='syncsite' || (o.nv && o.nv.getKey)) return;
       if(o.nv!==undefined && o.nv===o.ov) return;
       if(!pending.size && el.dataset.ss==='saved' && o.field.isDirty && !o.field.isDirty()) return;
       if(!pending.size || o.field.hasFocus) changed();
     });
     // MODX resource Content only. Never call save(), setDirty() or setContent().
     let tiny=null, savedHtml=null;
     const tinySeen=new WeakSet();
     function contentOf(ed){
       try { return ed.getContent(); } catch (_) { return null; }
     }
     function rememberContent(){
       if(tiny) savedHtml=contentOf(tiny);
     }
     function bindContent(){
       if(match[1] || !root.isConnected) return;
       const manager=window.tinymce || window.tinyMCE;
       const id=panel.contentField || 'ta';
       const ed=manager && manager.get && manager.get(id);
       if(!ed || !ed.on || tinySeen.has(ed)) return;
       tinySeen.add(ed);
       function ready(){
         if(!root.isConnected || ed.removed || manager.get(id)!==ed) return;
         tiny=ed;
         rememberContent();
         function check(){
           if(tiny!==ed || !root.isConnected || loadingRecord()) return;
           if(!pending.size && el.dataset.ss==='dirty') return;
           const current=contentOf(ed);
           if(current===null || current!==savedHtml) changed();
         }
         ed.on('input change undo redo',check);
         ed.on('ExecCommand',function(){Promise.resolve().then(check);});
         ed.on('remove',function(){if(tiny===ed) tiny=null;});
       }
       if(ed.initialized) ready();
       else ed.on('init',ready);
     }
     if(!match[1]){
       bindContent();
       let attempts=0;
       const poll=setInterval(function(){
         bindContent();
         if(tiny || ++attempts>=60 || !root.isConnected) clearInterval(poll);
       },250);
       const frames=new MutationObserver(function(records){
         if(records.some(r=>Array.from(r.addedNodes).some(n=>n.nodeType===1 &&
           (n.matches('iframe') || n.querySelector('iframe'))))) bindContent();
       });
       frames.observe(root,{childList:true,subtree:true});
       root.addEventListener('load',bindContent,true);
       panel.on('destroy',function(){
         clearInterval(poll);frames.disconnect();root.removeEventListener('load',bindContent,true);tiny=null;
       });
     }
     function scan() {
       root.querySelectorAll('.ace_editor').forEach(function(node){
         const editor=node.env && node.env.editor;
         if(!editor || editors.has(editor) || node.closest('.x-window')) return;
         editors.add(editor);
         baseline.set(editor,editor.getValue());
         let queued=false;
         editor.on('change',function(){
           if(!node.isConnected || loadingRecord()) return;
           if(pending.size) { changed(); return; }
           if(queued || el.dataset.ss==='dirty') return;
           // Ace setValue can emit remove + insert for the same text.
           // Compare the final document once, without a blind delay.
           queued=true;
           Promise.resolve().then(function(){
             queued=false;
             if(!pending.size && node.isConnected && editor.getValue()!==baseline.get(editor)) changed();
           });
         });
       });
     }
     scan();
     let scheduled=false;
     const observer=new MutationObserver(function(records){
       if(scheduled || !records.some(r=>Array.from(r.addedNodes).some(n=>
         n.nodeType===1 && (n.matches('.ace_editor') || n.querySelector('.ace_editor') ||
         n.parentElement && n.parentElement.classList.contains('ace_editor'))))) return;
       scheduled=true;
       requestAnimationFrame(function(){ scheduled=false; scan(); });
     });
     observer.observe(root,{childList:true,subtree:true,attributes:false});
     root.addEventListener('focusin',function(e){if(e.target.closest('.ace_editor')) scan();},true);
     panel.on('destroy',function(){observer.disconnect();});
     // Track the actual Ext submit, including Ctrl+S. Ignore form loads.
     panel.on('failureSubmit',function(){ if(!pending.size) paint('error'); });
     form.on('beforeaction',function(f,a){
       if(!a || a.type!=='submit') return;
       if(!pending.size) { rememberContent(); submitted=revision; failed=false; uncertain=false; }
       else uncertain=true;
       pending.set(a,setTimeout(function(){ finish(a,false); },120000));
       paint('saving');

     });
     function finish(a,ok) {
       if(!pending.has(a)) return;
       clearTimeout(pending.get(a));
       pending.delete(a);
       if(!ok) failed=true;
       if(pending.size) return;
       if(!failed && !uncertain && revision===submitted) remember();
       paint(failed ? 'error' : uncertain || revision!==submitted ? 'dirty':'saved');
     }
     form.on('actioncomplete',function(f,a){finish(a,!!(a.result && a.result.success));});
     form.on('actionfailed',function(f,a){finish(a,false);});
   }
   function retry(){ if(++tries<150) setTimeout(find,100); }
   find();
 }
 if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',start);
 else start();
})(__SS_CONFIG__);
</script>
HTML;
$modx->regClientStartupHTMLBlock(str_replace(
    ['__SS_CONFIG__','__SS_COLOR__','__SS_SPIN__'],
    [$config,$color,$enabled('animation')?'inline-block':'none'], $html
));
