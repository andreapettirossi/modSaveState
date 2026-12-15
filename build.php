<?php
use MODX\Revolution\{modX,modPlugin,modPluginEvent,modSystemSetting};
use MODX\Revolution\Transport\modPackageBuilder;
use xPDO\Transport\xPDOTransport as T;

if (PHP_SAPI !== 'cli') exit;
if (!isset($modx)) {
    if (empty($argv[1])) exit("Usage: php build.php /path/to/modx\n");
    require rtrim($argv[1],'/').'/config.core.php';
    require MODX_CORE_PATH.'vendor/autoload.php';
    $modx = new modX();
    $modx->initialize('mgr');
}
$builder = new modPackageBuilder($modx);
$builder->createPackage('modsavestate','1.0.0','beta1');
$builder->registerNamespace('modsavestate',false,true,'{core_path}components/modsavestate/');
$code = file_get_contents(__DIR__.'/plugin.php');
$code = trim(substr($code,5));
$plugin = $modx->newObject(modPlugin::class);
$plugin->fromArray(['name'=>'modSaveState','description'=>'Show the save status in the MODX Manager.','plugincode'=>$code,'disabled'=>0]);
$events=[];
foreach (['OnManagerPageBeforeRender'] as $name) {
    $event=$modx->newObject(modPluginEvent::class);
    $event->fromArray(['event'=>$name,'priority'=>10,'propertyset'=>0],'',true,true);
    $events[]=$event;
}
$plugin->addMany($events,'PluginEvents');
$attrs=[T::UNIQUE_KEY=>'name',T::PRESERVE_KEYS=>false,T::UPDATE_OBJECT=>true,
    T::RELATED_OBJECTS=>true,T::RELATED_OBJECT_ATTRIBUTES=>[
        'PluginEvents'=>[T::UNIQUE_KEY=>['pluginid','event'],T::PRESERVE_KEYS=>true,T::UPDATE_OBJECT=>true]
    ]];
$vehicle=$builder->createVehicle($plugin,$attrs);
$vehicle->resolve('file',['source'=>__DIR__.'/modsavestate','target'=>"return MODX_CORE_PATH . 'components/';"]);
$builder->putVehicle($vehicle);
foreach (['enabled','resource_enabled','template_enabled','chunk_enabled','snippet_enabled','plugin_enabled','saved_color','saved_label','animation'] as $key) {
    $setting=$modx->newObject(modSystemSetting::class);
    $color=$key==='saved_color';
    $area=$key==='enabled'?'general':(substr($key,-8)==='_enabled'?'editors':'appearance');
    $setting->fromArray(['key'=>'modsavestate.'.$key,'namespace'=>'modsavestate','area'=>'modsavestate_'.$area,
        'value'=>$color?'#495057':'1','xtype'=>$color?'textfield':'combo-boolean'],'',true,true);
    $builder->putVehicle($builder->createVehicle($setting,[T::UNIQUE_KEY=>'key',T::PRESERVE_KEYS=>true,T::UPDATE_OBJECT=>false]));
}
$builder->setPackageAttributes([
    'readme'=>file_get_contents(__DIR__.'/INSTALL.txt'),
    'license'=>file_get_contents(__DIR__.'/LICENSE'),
    'changelog'=>file_get_contents(__DIR__.'/CHANGELOG.txt'),
    'author'=>'Andrea Pettirossi',
    'website'=>'https://metododisegno.com',
]);
if (!$builder->pack()) throw new Exception('Build failed');
echo $builder->getSignature().".transport.zip\n";
