<?php

class EntityManager_9a5be93 extends \Doctrine\ORM\EntityManager implements \ProxyManager\Proxy\VirtualProxyInterface
{
    /**
     * @var \Doctrine\ORM\EntityManager|null wrapped object, if the proxy is initialized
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

    public function getConnection()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getConnection', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getConnection();
    }

    public function getMetadataFactory()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getMetadataFactory', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getMetadataFactory();
    }

    public function getExpressionBuilder()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getExpressionBuilder', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getExpressionBuilder();
    }

    public function beginTransaction()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'beginTransaction', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->beginTransaction();
    }

    public function getCache()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getCache', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getCache();
    }

    public function transactional($func)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'transactional', array('func' => $func), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->transactional($func);
    }

    public function wrapInTransaction(callable $func)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'wrapInTransaction', array('func' => $func), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->wrapInTransaction($func);
    }

    public function commit()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'commit', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->commit();
    }

    public function rollback()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'rollback', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->rollback();
    }

    public function getClassMetadata($className)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getClassMetadata', array('className' => $className), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getClassMetadata($className);
    }

    public function createQuery($dql = '')
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'createQuery', array('dql' => $dql), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->createQuery($dql);
    }

    public function createNamedQuery($name)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'createNamedQuery', array('name' => $name), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->createNamedQuery($name);
    }

    public function createNativeQuery($sql, \Doctrine\ORM\Query\ResultSetMapping $rsm)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'createNativeQuery', array('sql' => $sql, 'rsm' => $rsm), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->createNativeQuery($sql, $rsm);
    }

    public function createNamedNativeQuery($name)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'createNamedNativeQuery', array('name' => $name), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->createNamedNativeQuery($name);
    }

    public function createQueryBuilder()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'createQueryBuilder', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->createQueryBuilder();
    }

    public function flush($entity = null)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'flush', array('entity' => $entity), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->flush($entity);
    }

    public function find($className, $id, $lockMode = null, $lockVersion = null)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'find', array('className' => $className, 'id' => $id, 'lockMode' => $lockMode, 'lockVersion' => $lockVersion), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->find($className, $id, $lockMode, $lockVersion);
    }

    public function getReference($entityName, $id)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getReference', array('entityName' => $entityName, 'id' => $id), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getReference($entityName, $id);
    }

    public function getPartialReference($entityName, $identifier)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getPartialReference', array('entityName' => $entityName, 'identifier' => $identifier), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getPartialReference($entityName, $identifier);
    }

    public function clear($entityName = null)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'clear', array('entityName' => $entityName), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->clear($entityName);
    }

    public function close()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'close', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->close();
    }

    public function persist($entity)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'persist', array('entity' => $entity), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->persist($entity);
    }

    public function remove($entity)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'remove', array('entity' => $entity), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->remove($entity);
    }

    public function refresh($entity)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'refresh', array('entity' => $entity), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->refresh($entity);
    }

    public function detach($entity)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'detach', array('entity' => $entity), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->detach($entity);
    }

    public function merge($entity)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'merge', array('entity' => $entity), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->merge($entity);
    }

    public function copy($entity, $deep = false)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'copy', array('entity' => $entity, 'deep' => $deep), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->copy($entity, $deep);
    }

    public function lock($entity, $lockMode, $lockVersion = null)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'lock', array('entity' => $entity, 'lockMode' => $lockMode, 'lockVersion' => $lockVersion), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->lock($entity, $lockMode, $lockVersion);
    }

    public function getRepository($entityName)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getRepository', array('entityName' => $entityName), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getRepository($entityName);
    }

    public function contains($entity)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'contains', array('entity' => $entity), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->contains($entity);
    }

    public function getEventManager()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getEventManager', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getEventManager();
    }

    public function getConfiguration()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getConfiguration', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getConfiguration();
    }

    public function isOpen()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'isOpen', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->isOpen();
    }

    public function getUnitOfWork()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getUnitOfWork', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getUnitOfWork();
    }

    public function getHydrator($hydrationMode)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getHydrator', array('hydrationMode' => $hydrationMode), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getHydrator($hydrationMode);
    }

    public function newHydrator($hydrationMode)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'newHydrator', array('hydrationMode' => $hydrationMode), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->newHydrator($hydrationMode);
    }

    public function getProxyFactory()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getProxyFactory', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getProxyFactory();
    }

    public function initializeObject($obj)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'initializeObject', array('obj' => $obj), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->initializeObject($obj);
    }

    public function getFilters()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'getFilters', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->getFilters();
    }

    public function isFiltersStateClean()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'isFiltersStateClean', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->isFiltersStateClean();
    }

    public function hasFilters()
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, 'hasFilters', array(), $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        return $this->valueHolder646c0->hasFilters();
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

        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $instance, 'Doctrine\\ORM\\EntityManager')->__invoke($instance);

        $instance->initializerbe7f8 = $initializer;

        return $instance;
    }

    protected function __construct(\Doctrine\DBAL\Connection $conn, \Doctrine\ORM\Configuration $config, \Doctrine\Common\EventManager $eventManager)
    {
        static $reflection;

        if (! $this->valueHolder646c0) {
            $reflection = $reflection ?? new \ReflectionClass('Doctrine\\ORM\\EntityManager');
            $this->valueHolder646c0 = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $this, 'Doctrine\\ORM\\EntityManager')->__invoke($this);

        }

        $this->valueHolder646c0->__construct($conn, $config, $eventManager);
    }

    public function & __get($name)
    {
        $this->initializerbe7f8 && ($this->initializerbe7f8->__invoke($valueHolder646c0, $this, '__get', ['name' => $name], $this->initializerbe7f8) || 1) && $this->valueHolder646c0 = $valueHolder646c0;

        if (isset(self::$publicProperties6a077[$name])) {
            return $this->valueHolder646c0->$name;
        }

        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');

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

        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');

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

        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');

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

        $realInstanceReflection = new \ReflectionClass('Doctrine\\ORM\\EntityManager');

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
        \Closure::bind(function (\Doctrine\ORM\EntityManager $instance) {
            unset($instance->config, $instance->conn, $instance->metadataFactory, $instance->unitOfWork, $instance->eventManager, $instance->proxyFactory, $instance->repositoryFactory, $instance->expressionBuilder, $instance->closed, $instance->filterCollection, $instance->cache);
        }, $this, 'Doctrine\\ORM\\EntityManager')->__invoke($this);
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
