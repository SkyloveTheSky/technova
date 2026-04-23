<?php

class ModuleRepository_091bb2f extends \PrestaShop\PrestaShop\Core\Module\ModuleRepository implements \ProxyManager\Proxy\VirtualProxyInterface
{
    /**
     * @var \PrestaShop\PrestaShop\Core\Module\ModuleRepository|null wrapped object, if the proxy is initialized
     */
    private $valueHolder646c0 = null;

    /**
     * @var \Closure|null initializer responsible for generating the wrapped object
     */
    private $initializerbe7f8 = null;

    /**
     * @var bool[] map of public properties of the parent class
     */
    private static $publicProperties6a077 = [
        
    ];

    public function getList() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getList', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getList();
    }

    public function getInstalledModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getInstalledModules', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getInstalledModules();
    }

    public function getMustBeConfiguredModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getMustBeConfiguredModules', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getMustBeConfiguredModules();
    }

    public function getUpgradableModules() : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getUpgradableModules', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getUpgradableModules();
    }

    public function getModule(string $moduleName) : \PrestaShop\PrestaShop\Core\Module\ModuleInterface
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getModule', array('moduleName' => $moduleName), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getModule($moduleName);
    }

    public function getModulePath(string $moduleName) : ?string
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getModulePath', array('moduleName' => $moduleName), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getModulePath($moduleName);
    }

    public function setActionUrls(\PrestaShop\PrestaShop\Core\Module\ModuleCollection $collection) : \PrestaShop\PrestaShop\Core\Module\ModuleCollection
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'setActionUrls', array('collection' => $collection), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->setActionUrls($collection);
    }

    public function clearCache(?string $moduleName = null, bool $allShops = false) : bool
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'clearCache', array('moduleName' => $moduleName, 'allShops' => $allShops), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->clearCache($moduleName, $allShops);
    }

    /**
     * Constructor for lazy initialization
     *
     * @param \Closure|null $initializer
     */
    public static function staticProxyConstructor($initializer)
    {
        static $reflection;

        $reflection = $reflection ?? new \ReflectionClass(__CLASS__);
        $instance   = $reflection->newInstanceWithoutConstructor();

        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $instance, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($instance);

        $instance->initializerbe7f8 = $initializer;

        return $instance;
    }

    public function __construct(\PrestaShop\PrestaShop\Adapter\Module\ModuleDataProvider $moduleDataProvider, \PrestaShop\PrestaShop\Adapter\Module\AdminModuleDataProvider $adminModuleDataProvider, \Doctrine\Common\Cache\CacheProvider $cacheProvider, \PrestaShop\PrestaShop\Adapter\HookManager $hookManager, string $modulePath, int $contextLangId)
    {
        static $reflection;

        if (! $this->valueHolder646c0) {
            $reflection = $reflection ?? new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');
            $this->valueHolder646c0 = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $this, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($this);

        }

        $this->valueHolder646c0->__construct($moduleDataProvider, $adminModuleDataProvider, $cacheProvider, $hookManager, $modulePath, $contextLangId);
    }

    public function & __get($name)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, '__get', ['name' => $name], $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        if (isset(self::$publicProperties6a077[$name])) {
            return $this->valueHolder646c0->$name;
        }

        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');

        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder646c0;

            $backtrace = debug_backtrace(false, 1);
            trigger_error(
                sprintf(
                    'Undefined property: %s::$%s in %s on line %s',
                    $realInstanceReflection->getName(),
                    $name,
                    $backtrace[0]['file'],
                    $backtrace[0]['line']
                ),
                \E_USER_NOTICE
            );
            return $targetObject->$name;
        }

        $targetObject = $this->valueHolder646c0;
        $accessor = function & () use ($targetObject, $name) {
            return $targetObject->$name;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = & $accessor();

        return $returnValue;
    }

    public function __set($name, $value)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, '__set', array('name' => $name, 'value' => $value), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');

        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder646c0;

            $targetObject->$name = $value;

            return $targetObject->$name;
        }

        $targetObject = $this->valueHolder646c0;
        $accessor = function & () use ($targetObject, $name, $value) {
            $targetObject->$name = $value;

            return $targetObject->$name;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = & $accessor();

        return $returnValue;
    }

    public function __isset($name)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, '__isset', array('name' => $name), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');

        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder646c0;

            return isset($targetObject->$name);
        }

        $targetObject = $this->valueHolder646c0;
        $accessor = function () use ($targetObject, $name) {
            return isset($targetObject->$name);
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = $accessor();

        return $returnValue;
    }

    public function __unset($name)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, '__unset', array('name' => $name), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        $realInstanceReflection = new \ReflectionClass('PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository');

        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder646c0;

            unset($targetObject->$name);

            return;
        }

        $targetObject = $this->valueHolder646c0;
        $accessor = function () use ($targetObject, $name) {
            unset($targetObject->$name);

            return;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $accessor();
    }

    public function __clone()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, '__clone', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        $this->valueHolder646c0 = clone $this->valueHolder646c0;
    }

    public function __sleep()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, '__sleep', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return array('valueHolder646c0');
    }

    public function __wakeup()
    {
        \Closure::bind(function (\PrestaShop\PrestaShop\Core\Module\ModuleRepository $instance) {
            unset($instance->moduleDataProvider, $instance->adminModuleDataProvider, $instance->hookManager, $instance->cacheProvider, $instance->modulePath, $instance->installedModules, $instance->modulesFromHook, $instance->contextLangId);
        }, $this, 'PrestaShop\\PrestaShop\\Core\\Module\\ModuleRepository')->__invoke($this);
    }

    public function setProxyInitializer(\Closure $initializer = null) : void
    {
        $this->initializerbe7f8 = $initializer;
    }

    public function getProxyInitializer() : ?\Closure
    {
        return $this->initializerbe7f8;
    }

    public function initializeProxy() : bool
    {
        return $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'initializeProxy', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;
    }

    public function isProxyInitialized() : bool
    {
        return null !== $this->valueHolder646c0;
    }

    public function getWrappedValueHolderValue()
    {
        return $this->valueHolder646c0;
    }
}
