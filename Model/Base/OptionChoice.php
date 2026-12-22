<?php

namespace Option\Model\Base;

use \Exception;
use \PDO;
use Option\Model\OptionChoice as ChildOptionChoice;
use Option\Model\OptionChoiceI18n as ChildOptionChoiceI18n;
use Option\Model\OptionChoiceI18nQuery as ChildOptionChoiceI18nQuery;
use Option\Model\OptionChoiceQuery as ChildOptionChoiceQuery;
use Option\Model\OptionProduct as ChildOptionProduct;
use Option\Model\OptionProductQuery as ChildOptionProductQuery;
use Option\Model\Event\OptionChoiceEvent;
use Option\Model\Map\OptionChoiceI18nTableMap;
use Option\Model\Map\OptionChoiceTableMap;
use Propel\Runtime\Propel;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\ActiveQuery\ModelCriteria;
use Propel\Runtime\ActiveRecord\ActiveRecordInterface;
use Propel\Runtime\Collection\Collection;
use Propel\Runtime\Collection\ObjectCollection;
use Propel\Runtime\Connection\ConnectionInterface;
use Propel\Runtime\Exception\BadMethodCallException;
use Propel\Runtime\Exception\LogicException;
use Propel\Runtime\Exception\PropelException;
use Propel\Runtime\Map\TableMap;
use Propel\Runtime\Parser\AbstractParser;

/**
 * Base class that represents a row from the 'option_choice' table.
 *
 *
 *
 * @package    propel.generator.Option.Model.Base
 */
abstract class OptionChoice implements ActiveRecordInterface
{
    /**
     * TableMap class name
     *
     * @var string
     */
    public const TABLE_MAP = '\\Option\\Model\\Map\\OptionChoiceTableMap';


    /**
     * attribute to determine if this object has previously been saved.
     * @var bool
     */
    protected $new = true;

    /**
     * attribute to determine whether this object has been deleted.
     * @var bool
     */
    protected $deleted = false;

    /**
     * The columns that have been modified in current object.
     * Tracking modified columns allows us to only update modified columns.
     * @var array
     */
    protected $modifiedColumns = [];

    /**
     * The (virtual) columns that are added at runtime
     * The formatters can add supplementary columns based on a resultset
     * @var array
     */
    protected $virtualColumns = [];

    /**
     * The value for the id field.
     *
     * @var        int
     */
    protected ?int $id = null;

    /**
     * The value for the option_id field.
     *
     * @var        int
     */
    protected ?int $option_id = null;

    /**
     * The value for the surcharge field.
     *
     * Note: this column has a database default value of: '0.000000'
     * @var        string
     */
    protected ?string $surcharge = null;

    /**
     * The value for the position field.
     *
     * Note: this column has a database default value of: 0
     * @var        int
     */
    protected ?int $position = null;

    /**
     * @var        ChildOptionProduct
     */
    protected $aOptionProduct;

    /**
     * @var        ObjectCollection|ChildOptionChoiceI18n[] Collection to store aggregation of ChildOptionChoiceI18n objects.
     * @phpstan-var ObjectCollection&\Traversable<ChildOptionChoiceI18n> Collection to store aggregation of ChildOptionChoiceI18n objects.
     */
    protected $collOptionChoiceI18ns;
    protected $collOptionChoiceI18nsPartial;

    /**
     * Flag to prevent endless save loop, if this object is referenced
     * by another object which falls in this transaction.
     *
     * @var bool
     */
    protected $alreadyInSave = false;

    // i18n behavior

    /**
     * Current locale
     * @var        string
     */
    protected $currentLocale = 'en_US';

    /**
     * Current translation objects
     * @var        array[ChildOptionChoiceI18n]
     */
    protected $currentTranslations;

    /**
     * An array of objects scheduled for deletion.
     * @var ObjectCollection|ChildOptionChoiceI18n[]
     * @phpstan-var ObjectCollection&\Traversable<ChildOptionChoiceI18n>
     */
    protected $optionChoiceI18nsScheduledForDeletion = null;

    /**
     * Applies default values to this object.
     * This method should be called from the object's constructor (or
     * equivalent initialization method).
     * @see __construct()
     */
    public function applyDefaultValues(): void
    {
        $this->surcharge = '0.000000';
        $this->position = 0;
    }

    /**
     * Initializes internal state of Option\Model\Base\OptionChoice object.
     * @see applyDefaults()
     */
    public function __construct()
    {
        $this->applyDefaultValues();
    }

    /**
     * Returns whether the object has been modified.
     *
     * @return bool True if the object has been modified.
     */
    public function isModified(): bool
    {
        return !!$this->modifiedColumns;
    }

    /**
     * Has specified column been modified?
     *
     * @param string $col column fully qualified name (TableMap::TYPE_COLNAME), e.g. Book::AUTHOR_ID
     * @return bool True if $col has been modified.
     */
    public function isColumnModified(string $col): bool
    {
        return $this->modifiedColumns && isset($this->modifiedColumns[$col]);
    }

    /**
     * Get the columns that have been modified in this object.
     * @return array A unique list of the modified column names for this object.
     */
    public function getModifiedColumns(): array
    {
        return $this->modifiedColumns ? array_keys($this->modifiedColumns) : [];
    }

    /**
     * Returns whether the object has ever been saved.  This will
     * be false, if the object was retrieved from storage or was created
     * and then saved.
     *
     * @return bool True, if the object has never been persisted.
     */
    public function isNew(): bool
    {
        return $this->new;
    }

    /**
     * Setter for the isNew attribute.  This method will be called
     * by Propel-generated children and objects.
     *
     * @param bool $b the state of the object.
     */
    public function setNew(bool $b): void
    {
        $this->new = $b;
    }

    /**
     * Whether this object has been deleted.
     * @return bool The deleted state of this object.
     */
    public function isDeleted(): bool
    {
        return $this->deleted;
    }

    /**
     * Specify whether this object has been deleted.
     * @param bool $b The deleted state of this object.
     * @return void
     */
    public function setDeleted(bool $b): void
    {
        $this->deleted = $b;
    }

    /**
     * Sets the modified state for the object to be false.
     * @param string $col If supplied, only the specified column is reset.
     * @return void
     */
    public function resetModified(?string $col = null): void
    {
        if (null !== $col) {
            unset($this->modifiedColumns[$col]);
        } else {
            $this->modifiedColumns = [];
        }
    }

    /**
     * Compares this with another <code>OptionChoice</code> instance.  If
     * <code>obj</code> is an instance of <code>OptionChoice</code>, delegates to
     * <code>equals(OptionChoice)</code>.  Otherwise, returns <code>false</code>.
     *
     * @param mixed $obj The object to compare to.
     * @return bool Whether equal to the object specified.
     */
    public function equals($obj): bool
    {
        if (!$obj instanceof static) {
            return false;
        }

        if ($this === $obj) {
            return true;
        }

        if (null === $this->getPrimaryKey() || null === $obj->getPrimaryKey()) {
            return false;
        }

        return $this->getPrimaryKey() === $obj->getPrimaryKey();
    }

    /**
     * Get the associative array of the virtual columns in this object
     *
     * @return array<string, mixed>
     */
    public function getVirtualColumns(): array
    {
        return $this->virtualColumns;
    }

    /**
     * Checks the existence of a virtual column in this object
     *
     * @param string $name The virtual column name
     * @return bool
     */
    public function hasVirtualColumn(string $name): bool
    {
        return array_key_exists($name, $this->virtualColumns);
    }

    /**
     * Get the value of a virtual column in this object
     *
     * @param string $name The virtual column name
     *
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function getVirtualColumn(string $name): mixed
    {
        if (!$this->hasVirtualColumn($name)) {
            throw new PropelException(sprintf('Cannot get value of nonexistent virtual column `%s`.', $name));
        }

        return $this->virtualColumns[$name];
    }

    /**
     * Set the value of a virtual column in this object
     *
     * @param string $name The virtual column name
     * @param mixed $value The value to give to the virtual column
     *
     * @return $this The current object, for fluid interface
     */
    public function setVirtualColumn(string $name, mixed $value): static
    {
        $this->virtualColumns[$name] = $value;

        return $this;
    }

    /**
     * Logs a message using Propel::log().
     *
     * @param string $msg
     * @param int $priority One of the Propel::LOG_* logging levels
     * @return void
     */
    protected function log(string $msg, int $priority = Propel::LOG_INFO): void
    {
        Propel::log(\get_class($this) . ': ' . $msg, $priority);
    }

    /**
     * Export the current object properties to a string, using a given parser format
     * <code>
     * $book = BookQuery::create()->findPk(9012);
     * echo $book->exportTo('JSON');
     *  => {"Id":9012,"Title":"Don Juan","ISBN":"0140422161","Price":12.99,"PublisherId":1234,"AuthorId":5678}');
     * </code>
     *
     * @param \Propel\Runtime\Parser\AbstractParser|string $parser An AbstractParser instance, or a format name ('XML', 'YAML', 'JSON', 'CSV')
     * @param bool $includeLazyLoadColumns (optional) Whether to include lazy load(ed) columns. Defaults to TRUE.
     * @param string $keyType (optional) One of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME, TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM. Defaults to TableMap::TYPE_PHPNAME.
     * @return string The exported data
     */
    public function exportTo($parser, bool $includeLazyLoadColumns = true, string $keyType = TableMap::TYPE_PHPNAME): string
    {
        if (!$parser instanceof AbstractParser) {
            $parser = AbstractParser::getParser($parser);
        }

        return $parser->fromArray($this->toArray($keyType, $includeLazyLoadColumns, array(), true));
    }

    /**
     * Clean up internal collections prior to serializing
     * Avoids recursive loops that turn into segmentation faults when serializing
     *
     * @return array<string>
     */
    public function __sleep(): array
    {
        $this->clearAllReferences();

        $cls = new \ReflectionClass($this);
        $propertyNames = [];
        $serializableProperties = array_diff($cls->getProperties(), $cls->getProperties(\ReflectionProperty::IS_STATIC));

        foreach($serializableProperties as $property) {
            $propertyNames[] = $property->getName();
        }

        return $propertyNames;
    }

    /**
     * Get the [id] column value.
     *
     * @return int
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Get the [option_id] column value.
     *
     * @return int
     */
    public function getOptionId(): ?int
    {
        return $this->option_id;
    }

    /**
     * Get the [surcharge] column value.
     *
     * @return string
     */
    public function getSurcharge(): ?string
    {
        return $this->surcharge;
    }

    /**
     * Get the [position] column value.
     *
     * @return int
     */
    public function getPosition(): ?int
    {
        return $this->position;
    }

    /**
     * Set the value of [id] column.
     *
     * @param int $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setId(?int $v = null): static
    {
        if ($v !== null) {
            $v = (int) $v;
        }

        if ($this->id !== $v) {
            $this->id = $v;
            $this->modifiedColumns[OptionChoiceTableMap::COL_ID] = true;
        }

        return $this;
    }

    /**
     * Set the value of [option_id] column.
     *
     * @param int $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setOptionId(?int $v = null): static
    {
        if ($v !== null) {
            $v = (int) $v;
        }

        if ($this->option_id !== $v) {
            $this->option_id = $v;
            $this->modifiedColumns[OptionChoiceTableMap::COL_OPTION_ID] = true;
        }

        if ($this->aOptionProduct !== null && $this->aOptionProduct->getId() !== $v) {
            $this->aOptionProduct = null;
        }

        return $this;
    }

    /**
     * Set the value of [surcharge] column.
     *
     * @param string $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setSurcharge(?string $v = null): static
    {
        if ($v !== null) {
            $v = (string) $v;
        }

        if ($this->surcharge !== $v) {
            $this->surcharge = $v;
            $this->modifiedColumns[OptionChoiceTableMap::COL_SURCHARGE] = true;
        }

        return $this;
    }

    /**
     * Set the value of [position] column.
     *
     * @param int $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setPosition(?int $v = null): static
    {
        if ($v !== null) {
            $v = (int) $v;
        }

        if ($this->position !== $v) {
            $this->position = $v;
            $this->modifiedColumns[OptionChoiceTableMap::COL_POSITION] = true;
        }

        return $this;
    }

    /**
     * Indicates whether the columns in this object are only set to default values.
     *
     * This method can be used in conjunction with isModified() to indicate whether an object is both
     * modified _and_ has some values set which are non-default.
     *
     * @return bool Whether the columns in this object are only been set with default values.
     */
    public function hasOnlyDefaultValues(): bool
    {
            if ($this->surcharge !== '0.000000') {
                return false;
            }

            if ($this->position !== 0) {
                return false;
            }

        // otherwise, everything was equal, so return TRUE
        return true;
    }

    /**
     * Hydrates (populates) the object variables with values from the database resultset.
     *
     * An offset (0-based "start column") is specified so that objects can be hydrated
     * with a subset of the columns in the resultset rows.  This is needed, for example,
     * for results of JOIN queries where the resultset row includes columns from two or
     * more tables.
     *
     * @param array $row The row returned by DataFetcher->fetch().
     * @param int $startcol 0-based offset column which indicates which resultset column to start with.
     * @param bool $rehydrate Whether this object is being re-hydrated from the database.
     * @param string $indexType The index type of $row. Mostly DataFetcher->getIndexType().
                                  One of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME
     *                            TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM.
     *
     * @return int next starting column
     * @throws \Propel\Runtime\Exception\PropelException - Any caught Exception will be rewrapped as a PropelException.
     */
    public function hydrate(array $row, int $startcol = 0, bool $rehydrate = false, string $indexType = TableMap::TYPE_NUM): int
    {
        try {

            $col = $row[TableMap::TYPE_NUM == $indexType ? 0 + $startcol : OptionChoiceTableMap::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)];
            $this->id = (null !== $col) ? (int) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 1 + $startcol : OptionChoiceTableMap::translateFieldName('OptionId', TableMap::TYPE_PHPNAME, $indexType)];
            $this->option_id = (null !== $col) ? (int) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 2 + $startcol : OptionChoiceTableMap::translateFieldName('Surcharge', TableMap::TYPE_PHPNAME, $indexType)];
            $this->surcharge = (null !== $col) ? (string) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 3 + $startcol : OptionChoiceTableMap::translateFieldName('Position', TableMap::TYPE_PHPNAME, $indexType)];
            $this->position = (null !== $col) ? (int) $col : null;

            $this->resetModified();
            $this->setNew(false);

            if ($rehydrate) {
                $this->ensureConsistency();
            }

            return $startcol + 4; // 4 = OptionChoiceTableMap::NUM_HYDRATE_COLUMNS.

        } catch (Exception $e) {
            throw new PropelException(sprintf('Error populating %s object', '\\Option\\Model\\OptionChoice'), 0, $e);
        }
    }

    /**
     * Checks and repairs the internal consistency of the object.
     *
     * This method is executed after an already-instantiated object is re-hydrated
     * from the database.  It exists to check any foreign keys to make sure that
     * the objects related to the current object are correct based on foreign key.
     *
     * You can override this method in the stub class, but you should always invoke
     * the base method from the overridden method (i.e. parent::ensureConsistency()),
     * in case your model changes.
     *
     * @throws \Propel\Runtime\Exception\PropelException
     * @return void
     */
    public function ensureConsistency(): void
    {
        if ($this->aOptionProduct !== null && $this->option_id !== $this->aOptionProduct->getId()) {
            $this->aOptionProduct = null;
        }
    }

    /**
     * Reloads this object from datastore based on primary key and (optionally) resets all associated objects.
     *
     * This will only work if the object has been saved and has a valid primary key set.
     *
     * @param bool $deep (optional) Whether to also de-associated any related objects.
     * @param ConnectionInterface $con (optional) The ConnectionInterface connection to use.
     * @return void
     * @throws \Propel\Runtime\Exception\PropelException - if this object is deleted, unsaved or doesn't have pk match in db
     */
    public function reload(bool $deep = false, ?ConnectionInterface $con = null): void
    {
        if ($this->isDeleted()) {
            throw new PropelException("Cannot reload a deleted object.");
        }

        if ($this->isNew()) {
            throw new PropelException("Cannot reload an unsaved object.");
        }

        if ($con === null) {
            $con = Propel::getServiceContainer()->getReadConnection(OptionChoiceTableMap::DATABASE_NAME);
        }

        // We don't need to alter the object instance pool; we're just modifying this instance
        // already in the pool.

        $dataFetcher = ChildOptionChoiceQuery::create(null, $this->buildPkeyCriteria())->setFormatter(ModelCriteria::FORMAT_STATEMENT)->find($con);
        $row = $dataFetcher->fetch();
        $dataFetcher->close();
        if (!$row) {
            throw new PropelException('Cannot find matching row in the database to reload object values.');
        }
        $this->hydrate($row, 0, true, $dataFetcher->getIndexType()); // rehydrate

        if ($deep) {  // also de-associate any related objects?

            $this->aOptionProduct = null;
            $this->collOptionChoiceI18ns = null;

        } // if (deep)
    }

    /**
     * Removes this object from datastore and sets delete attribute.
     *
     * @param ConnectionInterface $con
     * @return void
     * @throws \Propel\Runtime\Exception\PropelException
     * @see OptionChoice::setDeleted()
     * @see OptionChoice::isDeleted()
     */
    public function delete(?ConnectionInterface $con = null): void
    {
        if ($this->isDeleted()) {
            throw new PropelException("This object has already been deleted.");
        }

        if ($con === null) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionChoiceTableMap::DATABASE_NAME);
        }

        $con->transaction(function () use ($con) {
            $deleteQuery = ChildOptionChoiceQuery::create()
                ->filterByPrimaryKey($this->getPrimaryKey());
            $ret = $this->preDelete($con);
            if ($ret) {
                $deleteQuery->delete($con);
                $this->postDelete($con);
                $this->setDeleted(true);
            }
        });
    }

    /**
     * Persists this object to the database.
     *
     * If the object is new, it inserts it; otherwise an update is performed.
     * All modified related objects will also be persisted in the doSave()
     * method.  This method wraps all precipitate database operations in a
     * single transaction.
     *
     * @param ConnectionInterface $con
     * @return int The number of rows affected by this insert/update and any referring fk objects' save() operations.
     * @throws \Propel\Runtime\Exception\PropelException
     * @see doSave()
     */
    public function save(?ConnectionInterface $con = null): int
    {
        if ($this->isDeleted()) {
            throw new PropelException("You cannot save an object that has been deleted.");
        }

        if ($this->alreadyInSave) {
            return 0;
        }

        if ($con === null) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionChoiceTableMap::DATABASE_NAME);
        }

        return $con->transaction(function () use ($con) {
            $ret = $this->preSave($con);
            $isInsert = $this->isNew();
            if ($isInsert) {
                $ret = $ret && $this->preInsert($con);
            } else {
                $ret = $ret && $this->preUpdate($con);
            }
            if ($ret) {
                $affectedRows = $this->doSave($con);
                if ($isInsert) {
                    $this->postInsert($con);
                } else {
                    $this->postUpdate($con);
                }
                $this->postSave($con);
                OptionChoiceTableMap::addInstanceToPool($this);
            } else {
                $affectedRows = 0;
            }

            return $affectedRows;
        });
    }

    /**
     * Performs the work of inserting or updating the row in the database.
     *
     * If the object is new, it inserts it; otherwise an update is performed.
     * All related objects are also updated in this method.
     *
     * @param ConnectionInterface $con
     * @return int The number of rows affected by this insert/update and any referring fk objects' save() operations.
     * @throws \Propel\Runtime\Exception\PropelException
     * @see save()
     */
    protected function doSave(ConnectionInterface $con): int
    {
        $affectedRows = 0; // initialize var to track total num of affected rows
        if (!$this->alreadyInSave) {
            $this->alreadyInSave = true;

            // We call the save method on the following object(s) if they
            // were passed to this object by their corresponding set
            // method.  This object relates to these object(s) by a
            // foreign key reference.

            if ($this->aOptionProduct !== null) {
                if ($this->aOptionProduct->isModified() || $this->aOptionProduct->isNew()) {
                    $affectedRows += $this->aOptionProduct->save($con);
                }
                $this->setOptionProduct($this->aOptionProduct);
            }

            if ($this->isNew() || $this->isModified()) {
                // persist changes
                if ($this->isNew()) {
                    $this->doInsert($con);
                    $affectedRows += 1;
                } else {
                    $affectedRows += $this->doUpdate($con);
                }
                $this->resetModified();
            }

            if ($this->optionChoiceI18nsScheduledForDeletion !== null) {
                if (!$this->optionChoiceI18nsScheduledForDeletion->isEmpty()) {
                    \Option\Model\OptionChoiceI18nQuery::create()
                        ->filterByPrimaryKeys($this->optionChoiceI18nsScheduledForDeletion->getPrimaryKeys(false))
                        ->delete($con);
                    $this->optionChoiceI18nsScheduledForDeletion = null;
                }
            }

            if ($this->collOptionChoiceI18ns !== null) {
                foreach ($this->collOptionChoiceI18ns as $referrerFK) {
                    if (!$referrerFK->isDeleted() && ($referrerFK->isNew() || $referrerFK->isModified())) {
                        $affectedRows += $referrerFK->save($con);
                    }
                }
            }

            $this->alreadyInSave = false;

        }

        return $affectedRows;
    }

    /**
     * Insert the row in the database.
     *
     * @param ConnectionInterface $con
     *
     * @throws \Propel\Runtime\Exception\PropelException
     * @see doSave()
     */
    protected function doInsert(ConnectionInterface $con): void
    {
        $modifiedColumns = [];
        $index = 0;

        $this->modifiedColumns[OptionChoiceTableMap::COL_ID] = true;
        if (null !== $this->id) {
            throw new PropelException('Cannot insert a value for auto-increment primary key (' . OptionChoiceTableMap::COL_ID . ')');
        }

         // check the columns in natural order for more readable SQL queries
        if ($this->isColumnModified(OptionChoiceTableMap::COL_ID)) {
            $modifiedColumns[':p' . $index++]  = '`id`';
        }
        if ($this->isColumnModified(OptionChoiceTableMap::COL_OPTION_ID)) {
            $modifiedColumns[':p' . $index++]  = '`option_id`';
        }
        if ($this->isColumnModified(OptionChoiceTableMap::COL_SURCHARGE)) {
            $modifiedColumns[':p' . $index++]  = '`surcharge`';
        }
        if ($this->isColumnModified(OptionChoiceTableMap::COL_POSITION)) {
            $modifiedColumns[':p' . $index++]  = '`position`';
        }

        $sql = sprintf(
            'INSERT INTO `option_choice` (%s) VALUES (%s)',
            implode(', ', $modifiedColumns),
            implode(', ', array_keys($modifiedColumns))
        );

        try {
            $stmt = $con->prepare($sql);
            foreach ($modifiedColumns as $identifier => $columnName) {
                switch ($columnName) {
                    case '`id`':
                        $stmt->bindValue($identifier, $this->id, PDO::PARAM_INT);

                        break;
                    case '`option_id`':
                        $stmt->bindValue($identifier, $this->option_id, PDO::PARAM_INT);

                        break;
                    case '`surcharge`':
                        $stmt->bindValue($identifier, $this->surcharge, PDO::PARAM_STR);

                        break;
                    case '`position`':
                        $stmt->bindValue($identifier, $this->position, PDO::PARAM_INT);

                        break;
                }
            }
            $stmt->execute();
        } catch (Exception $e) {
            Propel::log($e->getMessage(), Propel::LOG_ERR);
            throw new PropelException(sprintf('Unable to execute INSERT statement [%s]', $sql), 0, $e);
        }

        try {
            $pk = $con->lastInsertId();
        } catch (Exception $e) {
            throw new PropelException('Unable to get autoincrement id.', 0, $e);
        }
        $this->setId($pk);

        $this->setNew(false);
    }

    /**
     * Update the row in the database.
     *
     * @param ConnectionInterface $con
     *
     * @return int Number of updated rows
     * @see doSave()
     */
    protected function doUpdate(ConnectionInterface $con): int
    {
        $selectCriteria = $this->buildPkeyCriteria();
        $valuesCriteria = $this->buildCriteria();

        return $selectCriteria->doUpdate($valuesCriteria, $con);
    }

    /**
     * Retrieves a field from the object by name passed in as a string.
     *
     * @param string $name name
     * @param string $type The type of fieldname the $name is of:
     *                     one of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME
     *                     TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM.
     *                     Defaults to TableMap::TYPE_PHPNAME.
     * @return mixed Value of field.
     */
    public function getByName(string $name, string $type = TableMap::TYPE_PHPNAME)
    {
        $pos = OptionChoiceTableMap::translateFieldName($name, $type, TableMap::TYPE_NUM);
        $field = $this->getByPosition($pos);

        return $field;
    }

    /**
     * Retrieves a field from the object by Position as specified in the xml schema.
     * Zero-based.
     *
     * @param int $pos Position in XML schema
     * @return mixed Value of field at $pos
     */
    public function getByPosition(int $pos)
    {
        switch ($pos) {
            case 0:
                return $this->getId();

            case 1:
                return $this->getOptionId();

            case 2:
                return $this->getSurcharge();

            case 3:
                return $this->getPosition();

            default:
                return null;
        } // switch()
    }

    /**
     * Exports the object as an array.
     *
     * You can specify the key type of the array by passing one of the class
     * type constants.
     *
     * @param string $keyType (optional) One of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME,
     *                    TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM.
     *                    Defaults to TableMap::TYPE_PHPNAME.
     * @param bool $includeLazyLoadColumns (optional) Whether to include lazy loaded columns. Defaults to TRUE.
     * @param array $alreadyDumpedObjects List of objects to skip to avoid recursion
     * @param bool $includeForeignObjects (optional) Whether to include hydrated related objects. Default to FALSE.
     *
     * @return array An associative array containing the field names (as keys) and field values
     */
    public function toArray(string $keyType = TableMap::TYPE_PHPNAME, bool $includeLazyLoadColumns = true, array $alreadyDumpedObjects = [], bool $includeForeignObjects = false): array
    {
        if (isset($alreadyDumpedObjects['OptionChoice'][$this->hashCode()])) {
            return ['*RECURSION*'];
        }
        $alreadyDumpedObjects['OptionChoice'][$this->hashCode()] = true;
        $keys = OptionChoiceTableMap::getFieldNames($keyType);
        $result = [
            $keys[0] => $this->getId(),
            $keys[1] => $this->getOptionId(),
            $keys[2] => $this->getSurcharge(),
            $keys[3] => $this->getPosition(),
        ];
        $virtualColumns = $this->virtualColumns;
        foreach ($virtualColumns as $key => $virtualColumn) {
            $result[$key] = $virtualColumn;
        }

        if ($includeForeignObjects) {
            if (null !== $this->aOptionProduct) {

                switch ($keyType) {
                    case TableMap::TYPE_CAMELNAME:
                        $key = 'optionProduct';
                        break;
                    case TableMap::TYPE_FIELDNAME:
                        $key = 'option_product';
                        break;
                    default:
                        $key = 'OptionProduct';
                }

                $result[$key] = $this->aOptionProduct->toArray($keyType, $includeLazyLoadColumns,  $alreadyDumpedObjects, true);
            }
            if (null !== $this->collOptionChoiceI18ns) {

                switch ($keyType) {
                    case TableMap::TYPE_CAMELNAME:
                        $key = 'optionChoiceI18ns';
                        break;
                    case TableMap::TYPE_FIELDNAME:
                        $key = 'option_choice_i18ns';
                        break;
                    default:
                        $key = 'OptionChoiceI18ns';
                }

                $result[$key] = $this->collOptionChoiceI18ns->toArray(null, false, $keyType, $includeLazyLoadColumns, $alreadyDumpedObjects);
            }
        }

        return $result;
    }

    /**
     * Sets a field from the object by name passed in as a string.
     *
     * @param string $name
     * @param mixed $value field value
     * @param string $type The type of fieldname the $name is of:
     *                one of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME
     *                TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM.
     *                Defaults to TableMap::TYPE_PHPNAME.
     * @return $this
     */
    public function setByName(string $name, $value, string $type = TableMap::TYPE_PHPNAME)
    {
        $pos = OptionChoiceTableMap::translateFieldName($name, $type, TableMap::TYPE_NUM);

        $this->setByPosition($pos, $value);

        return $this;
    }

    /**
     * Sets a field from the object by Position as specified in the xml schema.
     * Zero-based.
     *
     * @param int $pos position in xml schema
     * @param mixed $value field value
     * @return $this
     */
    public function setByPosition(int $pos, $value)
    {
        switch ($pos) {
            case 0:
                $this->setId($value);
                break;
            case 1:
                $this->setOptionId($value);
                break;
            case 2:
                $this->setSurcharge($value);
                break;
            case 3:
                $this->setPosition($value);
                break;
        } // switch()

        return $this;
    }

    /**
     * Populates the object using an array.
     *
     * This is particularly useful when populating an object from one of the
     * request arrays (e.g. $_POST).  This method goes through the column
     * names, checking to see whether a matching key exists in populated
     * array. If so the setByName() method is called for that column.
     *
     * You can specify the key type of the array by additionally passing one
     * of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME,
     * TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM.
     * The default key type is the column's TableMap::TYPE_PHPNAME.
     *
     * @param array $arr An array to populate the object from.
     * @param string $keyType The type of keys the array uses.
     * @return $this
     */
    public function fromArray(array $arr, string $keyType = TableMap::TYPE_PHPNAME)
    {
        $keys = OptionChoiceTableMap::getFieldNames($keyType);

        if (array_key_exists($keys[0], $arr)) {
            $this->setId($arr[$keys[0]]);
        }
        if (array_key_exists($keys[1], $arr)) {
            $this->setOptionId($arr[$keys[1]]);
        }
        if (array_key_exists($keys[2], $arr)) {
            $this->setSurcharge($arr[$keys[2]]);
        }
        if (array_key_exists($keys[3], $arr)) {
            $this->setPosition($arr[$keys[3]]);
        }

        return $this;
    }

     /**
     * Populate the current object from a string, using a given parser format
     * <code>
     * $book = new Book();
     * $book->importFrom('JSON', '{"Id":9012,"Title":"Don Juan","ISBN":"0140422161","Price":12.99,"PublisherId":1234,"AuthorId":5678}');
     * </code>
     *
     * You can specify the key type of the array by additionally passing one
     * of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME,
     * TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM.
     * The default key type is the column's TableMap::TYPE_PHPNAME.
     *
     * @param mixed $parser A AbstractParser instance,
     *                       or a format name ('XML', 'YAML', 'JSON', 'CSV')
     * @param string $data The source data to import from
     * @param string $keyType The type of keys the array uses.
     *
     * @return $this The current object, for fluid interface
     */
    public function importFrom($parser, string $data, string $keyType = TableMap::TYPE_PHPNAME)
    {
        if (!$parser instanceof AbstractParser) {
            $parser = AbstractParser::getParser($parser);
        }

        $this->fromArray($parser->toArray($data), $keyType);

        return $this;
    }

    /**
     * Build a Criteria object containing the values of all modified columns in this object.
     *
     * @return \Propel\Runtime\ActiveQuery\Criteria The Criteria object containing all modified values.
     */
    public function buildCriteria(): Criteria
    {
        $criteria = new Criteria(OptionChoiceTableMap::DATABASE_NAME);

        if ($this->isColumnModified(OptionChoiceTableMap::COL_ID)) {
            $criteria->add(OptionChoiceTableMap::COL_ID, $this->id);
        }
        if ($this->isColumnModified(OptionChoiceTableMap::COL_OPTION_ID)) {
            $criteria->add(OptionChoiceTableMap::COL_OPTION_ID, $this->option_id);
        }
        if ($this->isColumnModified(OptionChoiceTableMap::COL_SURCHARGE)) {
            $criteria->add(OptionChoiceTableMap::COL_SURCHARGE, $this->surcharge);
        }
        if ($this->isColumnModified(OptionChoiceTableMap::COL_POSITION)) {
            $criteria->add(OptionChoiceTableMap::COL_POSITION, $this->position);
        }

        return $criteria;
    }

    /**
     * Builds a Criteria object containing the primary key for this object.
     *
     * Unlike buildCriteria() this method includes the primary key values regardless
     * of whether they have been modified.
     *
     * @throws LogicException if no primary key is defined
     *
     * @return \Propel\Runtime\ActiveQuery\Criteria The Criteria object containing value(s) for primary key(s).
     */
    public function buildPkeyCriteria(): Criteria
    {
        $criteria = ChildOptionChoiceQuery::create();
        $criteria->add(OptionChoiceTableMap::COL_ID, $this->id);

        return $criteria;
    }

    /**
     * If the primary key is not null, return the hashcode of the
     * primary key. Otherwise, return the hash code of the object.
     *
     * @return int|string Hashcode
     */
    public function hashCode()
    {
        $validPk = null !== $this->getId();

        $validPrimaryKeyFKs = 0;
        $primaryKeyFKs = [];

        if ($validPk) {
            return crc32(json_encode($this->getPrimaryKey(), JSON_UNESCAPED_UNICODE));
        } elseif ($validPrimaryKeyFKs) {
            return crc32(json_encode($primaryKeyFKs, JSON_UNESCAPED_UNICODE));
        }

        return sprintf('%016x%016x', spl_object_id($this), 0);
    }

    /**
     * Returns the primary key for this object (row).
     * @return int
     */
    public function getPrimaryKey()
    {
        return $this->getId();
    }

    /**
     * Generic method to set the primary key (id column).
     *
     * @param int|null $key Primary key.
     * @return void
     */
    public function setPrimaryKey(?int $key = null): void
    {
        $this->setId($key);
    }

    /**
     * Returns true if the primary key for this object is null.
     *
     * @return bool
     */
    public function isPrimaryKeyNull(): bool
    {
        return null === $this->getId();
    }

    /**
     * Sets contents of passed object to values from current object.
     *
     * If desired, this method can also make copies of all associated (fkey referrers)
     * objects.
     *
     * @param object $copyObj An object of \Option\Model\OptionChoice (or compatible) type.
     * @param bool $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
     * @param bool $makeNew Whether to reset autoincrement PKs and make the object new.
     * @throws \Propel\Runtime\Exception\PropelException
     * @return void
     */
    public function copyInto(object $copyObj, bool $deepCopy = false, bool $makeNew = true): void
    {
        $copyObj->setOptionId($this->getOptionId());
        $copyObj->setSurcharge($this->getSurcharge());
        $copyObj->setPosition($this->getPosition());

        if ($deepCopy) {
            // important: temporarily setNew(false) because this affects the behavior of
            // the getter/setter methods for fkey referrer objects.
            $copyObj->setNew(false);

            foreach ($this->getOptionChoiceI18ns() as $relObj) {
                if ($relObj !== $this) {  // ensure that we don't try to copy a reference to ourselves
                    $copyObj->addOptionChoiceI18n($relObj->copy($deepCopy));
                }
            }

        } // if ($deepCopy)

        if ($makeNew) {
            $copyObj->setNew(true);
            $copyObj->setId(NULL); // this is a auto-increment column, so set to default value
        }
    }

    /**
     * Makes a copy of this object that will be inserted as a new row in table when saved.
     * It creates a new object filling in the simple attributes, but skipping any primary
     * keys that are defined for the table.
     *
     * If desired, this method can also make copies of all associated (fkey referrers)
     * objects.
     *
     * @param bool $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
     * @return \Option\Model\OptionChoice Clone of current object.
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function copy(bool $deepCopy = false)
    {
        // we use \get_class(), because this might be a subclass
        $clazz = \get_class($this);
        $copyObj = new $clazz();
        $this->copyInto($copyObj, $deepCopy);

        return $copyObj;
    }

    /**
     * Declares an association between this object and a ChildOptionProduct object.
     *
     * @param ChildOptionProduct $v
     * @return $this The current object (for fluent API support)
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function setOptionProduct(?ChildOptionProduct $v = null)
    {
        if ($v === null) {
            $this->setOptionId(NULL);
        } else {
            $this->setOptionId($v->getId());
        }

        $this->aOptionProduct = $v;

        // Add binding for other direction of this n:n relationship.
        // If this object has already been added to the ChildOptionProduct object, it will not be re-added.
        if ($v !== null) {
            $v->addOptionChoice($this);
        }


        return $this;
    }


    /**
     * Get the associated ChildOptionProduct object
     *
     * @param ConnectionInterface $con Optional Connection object.
     * @return ChildOptionProduct The associated ChildOptionProduct object.
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function getOptionProduct(?ConnectionInterface $con = null)
    {
        if ($this->aOptionProduct === null && ($this->option_id != 0)) {
            $this->aOptionProduct = ChildOptionProductQuery::create()->findPk($this->option_id, $con);
            /* The following can be used additionally to
                guarantee the related object contains a reference
                to this object.  This level of coupling may, however, be
                undesirable since it could result in an only partially populated collection
                in the referenced object.
                $this->aOptionProduct->addOptionChoices($this);
             */
        }

        return $this->aOptionProduct;
    }


    /**
     * Initializes a collection based on the name of a relation.
     * Avoids crafting an 'init[$relationName]s' method name
     * that wouldn't work when StandardEnglishPluralizer is used.
     *
     * @param string $relationName The name of the relation to initialize
     * @return void
     */
    public function initRelation($relationName): void
    {
        if ('OptionChoiceI18n' === $relationName) {
            $this->initOptionChoiceI18ns();
            return;
        }
    }

    /**
     * Clears out the collOptionChoiceI18ns collection
     *
     * This does not modify the database; however, it will remove any associated objects, causing
     * them to be refetched by subsequent calls to accessor method.
     *
     * @return $this
     * @see addOptionChoiceI18ns()
     */
    public function clearOptionChoiceI18ns()
    {
        $this->collOptionChoiceI18ns = null; // important to set this to NULL since that means it is uninitialized

        return $this;
    }

    /**
     * Reset is the collOptionChoiceI18ns collection loaded partially.
     *
     * @return void
     */
    public function resetPartialOptionChoiceI18ns($v = true): void
    {
        $this->collOptionChoiceI18nsPartial = $v;
    }

    /**
     * Initializes the collOptionChoiceI18ns collection.
     *
     * By default this just sets the collOptionChoiceI18ns collection to an empty array (like clearcollOptionChoiceI18ns());
     * however, you may wish to override this method in your stub class to provide setting appropriate
     * to your application -- for example, setting the initial array to the values stored in database.
     *
     * @param bool $overrideExisting If set to true, the method call initializes
     *                                        the collection even if it is not empty
     *
     * @return void
     */
    public function initOptionChoiceI18ns(bool $overrideExisting = true): void
    {
        if (null !== $this->collOptionChoiceI18ns && !$overrideExisting) {
            return;
        }

        $collectionClassName = OptionChoiceI18nTableMap::getTableMap()->getCollectionClassName();

        $this->collOptionChoiceI18ns = new $collectionClassName;
        $this->collOptionChoiceI18ns->setModel('\Option\Model\OptionChoiceI18n');
    }

    /**
     * Gets an array of ChildOptionChoiceI18n objects which contain a foreign key that references this object.
     *
     * If the $criteria is not null, it is used to always fetch the results from the database.
     * Otherwise the results are fetched from the database the first time, then cached.
     * Next time the same method is called without $criteria, the cached collection is returned.
     * If this ChildOptionChoice is new, it will return
     * an empty collection or the current collection; the criteria is ignored on a new object.
     *
     * @param Criteria $criteria optional Criteria object to narrow the query
     * @param ConnectionInterface $con optional connection object
     * @return ObjectCollection|ChildOptionChoiceI18n[] List of ChildOptionChoiceI18n objects
     * @phpstan-return ObjectCollection&\Traversable<ChildOptionChoiceI18n> List of ChildOptionChoiceI18n objects
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function getOptionChoiceI18ns(?Criteria $criteria = null, ?ConnectionInterface $con = null)
    {
        $partial = $this->collOptionChoiceI18nsPartial && !$this->isNew();
        if (null === $this->collOptionChoiceI18ns || null !== $criteria || $partial) {
            if ($this->isNew()) {
                // return empty collection
                if (null === $this->collOptionChoiceI18ns) {
                    $this->initOptionChoiceI18ns();
                } else {
                    $collectionClassName = OptionChoiceI18nTableMap::getTableMap()->getCollectionClassName();

                    $collOptionChoiceI18ns = new $collectionClassName;
                    $collOptionChoiceI18ns->setModel('\Option\Model\OptionChoiceI18n');

                    return $collOptionChoiceI18ns;
                }
            } else {
                $collOptionChoiceI18ns = ChildOptionChoiceI18nQuery::create(null, $criteria)
                    ->filterByOptionChoice($this)
                    ->find($con);

                if (null !== $criteria) {
                    if (false !== $this->collOptionChoiceI18nsPartial && count($collOptionChoiceI18ns)) {
                        $this->initOptionChoiceI18ns(false);

                        foreach ($collOptionChoiceI18ns as $obj) {
                            if (false == $this->collOptionChoiceI18ns->contains($obj)) {
                                $this->collOptionChoiceI18ns->append($obj);
                            }
                        }

                        $this->collOptionChoiceI18nsPartial = true;
                    }

                    return $collOptionChoiceI18ns;
                }

                if ($partial && $this->collOptionChoiceI18ns) {
                    foreach ($this->collOptionChoiceI18ns as $obj) {
                        if ($obj->isNew()) {
                            $collOptionChoiceI18ns[] = $obj;
                        }
                    }
                }

                $this->collOptionChoiceI18ns = $collOptionChoiceI18ns;
                $this->collOptionChoiceI18nsPartial = false;
            }
        }

        return $this->collOptionChoiceI18ns;
    }

    /**
     * Sets a collection of ChildOptionChoiceI18n objects related by a one-to-many relationship
     * to the current object.
     * It will also schedule objects for deletion based on a diff between old objects (aka persisted)
     * and new objects from the given Propel collection.
     *
     * @param Collection $optionChoiceI18ns A Propel collection.
     * @param ConnectionInterface $con Optional connection object
     * @return $this The current object (for fluent API support)
     */
    public function setOptionChoiceI18ns(Collection $optionChoiceI18ns, ?ConnectionInterface $con = null)
    {
        /** @var ChildOptionChoiceI18n[] $optionChoiceI18nsToDelete */
        $optionChoiceI18nsToDelete = $this->getOptionChoiceI18ns(new Criteria(), $con)->diff($optionChoiceI18ns);


        //since at least one column in the foreign key is at the same time a PK
        //we can not just set a PK to NULL in the lines below. We have to store
        //a backup of all values, so we are able to manipulate these items based on the onDelete value later.
        $this->optionChoiceI18nsScheduledForDeletion = clone $optionChoiceI18nsToDelete;

        foreach ($optionChoiceI18nsToDelete as $optionChoiceI18nRemoved) {
            $optionChoiceI18nRemoved->setOptionChoice(null);
        }

        $this->collOptionChoiceI18ns = null;
        foreach ($optionChoiceI18ns as $optionChoiceI18n) {
            $this->addOptionChoiceI18n($optionChoiceI18n);
        }

        $this->collOptionChoiceI18ns = $optionChoiceI18ns;
        $this->collOptionChoiceI18nsPartial = false;

        return $this;
    }

    /**
     * Returns the number of related OptionChoiceI18n objects.
     *
     * @param Criteria $criteria
     * @param bool $distinct
     * @param ConnectionInterface $con
     * @return int Count of related OptionChoiceI18n objects.
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function countOptionChoiceI18ns(?Criteria $criteria = null, bool $distinct = false, ?ConnectionInterface $con = null): int
    {
        $partial = $this->collOptionChoiceI18nsPartial && !$this->isNew();
        if (null === $this->collOptionChoiceI18ns || null !== $criteria || $partial) {
            if ($this->isNew() && null === $this->collOptionChoiceI18ns) {
                return 0;
            }

            if ($partial && !$criteria) {
                return count($this->getOptionChoiceI18ns());
            }

            $query = ChildOptionChoiceI18nQuery::create(null, $criteria);
            if ($distinct) {
                $query->distinct();
            }

            return $query
                ->filterByOptionChoice($this)
                ->count($con);
        }

        return count($this->collOptionChoiceI18ns);
    }

    /**
     * Method called to associate a ChildOptionChoiceI18n object to this object
     * through the ChildOptionChoiceI18n foreign key attribute.
     *
     * @param ChildOptionChoiceI18n $l ChildOptionChoiceI18n
     * @return $this The current object (for fluent API support)
     */
    public function addOptionChoiceI18n(ChildOptionChoiceI18n $l)
    {
        if ($l && $locale = $l->getLocale()) {
            $this->setLocale($locale);
            $this->currentTranslations[$locale] = $l;
        }
        if ($this->collOptionChoiceI18ns === null) {
            $this->initOptionChoiceI18ns();
            $this->collOptionChoiceI18nsPartial = true;
        }

        if (!$this->collOptionChoiceI18ns->contains($l)) {
            $this->doAddOptionChoiceI18n($l);

            if ($this->optionChoiceI18nsScheduledForDeletion and $this->optionChoiceI18nsScheduledForDeletion->contains($l)) {
                $this->optionChoiceI18nsScheduledForDeletion->remove($this->optionChoiceI18nsScheduledForDeletion->search($l));
            }
        }

        return $this;
    }

    /**
     * @param ChildOptionChoiceI18n $optionChoiceI18n The ChildOptionChoiceI18n object to add.
     */
    protected function doAddOptionChoiceI18n(ChildOptionChoiceI18n $optionChoiceI18n): void
    {
        $this->collOptionChoiceI18ns[]= $optionChoiceI18n;
        $optionChoiceI18n->setOptionChoice($this);
    }

    /**
     * @param ChildOptionChoiceI18n $optionChoiceI18n The ChildOptionChoiceI18n object to remove.
     * @return $this The current object (for fluent API support)
     */
    public function removeOptionChoiceI18n(ChildOptionChoiceI18n $optionChoiceI18n)
    {
        if ($this->getOptionChoiceI18ns()->contains($optionChoiceI18n)) {
            $pos = $this->collOptionChoiceI18ns->search($optionChoiceI18n);
            $this->collOptionChoiceI18ns->remove($pos);
            if (null === $this->optionChoiceI18nsScheduledForDeletion) {
                $this->optionChoiceI18nsScheduledForDeletion = clone $this->collOptionChoiceI18ns;
                $this->optionChoiceI18nsScheduledForDeletion->clear();
            }
            $this->optionChoiceI18nsScheduledForDeletion[]= clone $optionChoiceI18n;
            $optionChoiceI18n->setOptionChoice(null);
        }

        return $this;
    }

    /**
     * Clears the current object, sets all attributes to their default values and removes
     * outgoing references as well as back-references (from other objects to this one. Results probably in a database
     * change of those foreign objects when you call `save` there).
     *
     * @return $this
     */
    public function clear()
    {
        if (null !== $this->aOptionProduct) {
            $this->aOptionProduct->removeOptionChoice($this);
        }
        $this->id = null;
        $this->option_id = null;
        $this->surcharge = null;
        $this->position = null;
        $this->alreadyInSave = false;
        $this->clearAllReferences();
        $this->applyDefaultValues();
        $this->resetModified();
        $this->setNew(true);
        $this->setDeleted(false);

        return $this;
    }

    /**
     * Resets all references and back-references to other model objects or collections of model objects.
     *
     * This method is used to reset all php object references (not the actual reference in the database).
     * Necessary for object serialisation.
     *
     * @param bool $deep Whether to also clear the references on all referrer objects.
     * @return $this
     */
    public function clearAllReferences(bool $deep = false)
    {
        if ($deep) {
            if ($this->collOptionChoiceI18ns) {
                foreach ($this->collOptionChoiceI18ns as $o) {
                    $o->clearAllReferences($deep);
                }
            }
        } // if ($deep)

        // i18n behavior
        $this->currentLocale = 'en_US';
        $this->currentTranslations = null;

        $this->collOptionChoiceI18ns = null;
        $this->aOptionProduct = null;
        return $this;
    }

    /**
     * Return the string representation of this object
     *
     * @return string
     */
    public function __toString()
    {
        return (string) $this->exportTo(OptionChoiceTableMap::DEFAULT_STRING_FORMAT);
    }

    // i18n behavior

    /**
     * Sets the locale for translations
     *
     * @param string $locale Locale to use for the translation, e.g. 'fr_FR'
     *
     * @return $this The current object (for fluent API support)
     */
    public function setLocale($locale = 'en_US')
    {
        $this->currentLocale = $locale;

        return $this;
    }

    /**
     * Gets the locale for translations
     *
     * @return string $locale Locale to use for the translation, e.g. 'fr_FR'
     */
    public function getLocale()
    {
        return $this->currentLocale;
    }

    /**
     * Returns the current translation for a given locale
     *
     * @param string $locale Locale to use for the translation, e.g. 'fr_FR'
     * @param ConnectionInterface|null $con an optional connection object
     *
     * @return ChildOptionChoiceI18n */
    public function getTranslation(string $locale = 'en_US', ?ConnectionInterface $con = null)
    {
        if (!isset($this->currentTranslations[$locale])) {
            if (null !== $this->collOptionChoiceI18ns) {
                foreach ($this->collOptionChoiceI18ns as $translation) {
                    if ($translation->getLocale() == $locale) {
                        $this->currentTranslations[$locale] = $translation;

                        return $translation;
                    }
                }
            }
            if ($this->isNew()) {
                $translation = new ChildOptionChoiceI18n();
                $translation->setLocale($locale);
            } else {
                $translation = ChildOptionChoiceI18nQuery::create()
                    ->filterByPrimaryKey(array($this->getPrimaryKey(), $locale))
                    ->findOneOrCreate($con);
                $this->currentTranslations[$locale] = $translation;
            }
            $this->addOptionChoiceI18n($translation);
        }

        return $this->currentTranslations[$locale];
    }

    /**
     * Remove the translation for a given locale
     *
     * @param string $locale Locale to use for the translation, e.g. 'fr_FR'
     * @param ConnectionInterface|null $con an optional connection object
     *
     * @return $this The current object (for fluent API support)
     */
    public function removeTranslation(string $locale = 'en_US', ?ConnectionInterface $con = null)
    {
        if (!$this->isNew()) {
            ChildOptionChoiceI18nQuery::create()
                ->filterByPrimaryKey(array($this->getPrimaryKey(), $locale))
                ->delete($con);
        }
        unset($this->currentTranslations[$locale]);
        foreach ($this->collOptionChoiceI18ns as $key => $translation) {
            if ($translation->getLocale() == $locale) {
                unset($this->collOptionChoiceI18ns[$key]);
                break;
            }
        }

        return $this;
    }

    /**
     * Returns the current translation
     *
     * @param ConnectionInterface|null $con an optional connection object
     *
     * @return ChildOptionChoiceI18n */
    public function getCurrentTranslation(?ConnectionInterface $con = null)
    {
        return $this->getTranslation($this->getLocale(), $con);
    }


        /**
         * Get the [title] column value.
         *
         * @return string|null
         */
        public function getTitle(): ?string
        {
        return $this->getCurrentTranslation()->getTitle();
    }


        /**
         * Set the value of [title] column.
         *
         * @param string|null $v New value
         * @return $this The current object (for fluent API support)
         */
        public function setTitle(?string $v = null): static
        {    $this->getCurrentTranslation()->setTitle($v);

        return $this;
    }

    /**
     * Code to be run before persisting the object
     * @param ConnectionInterface|null $con
     * @return bool
     */
    public function preSave(?ConnectionInterface $con = null): bool
    {

        if (null !== $con
            && method_exists($con, 'getEventDispatcher')
            && null !== $con->getEventDispatcher()
        ) {
            $event = new OptionChoiceEvent($this);

            $con->getEventDispatcher()
                ->dispatch(
                    $event,
                    OptionChoiceEvent::PRE_SAVE
                );

            return !$event->isPropagationStopped();
        }

        return true;
    }

    /**
     * Code to be run after persisting the object
     * @param ConnectionInterface|null $con
     * @return void
     */
    public function postSave(?ConnectionInterface $con = null): void
    {

        if (null !== $con
            && method_exists($con, 'getEventDispatcher')
            && null !== $con->getEventDispatcher()
        ) {
            $con->getEventDispatcher()
                ->dispatch(
                    new OptionChoiceEvent($this),
                    OptionChoiceEvent::POST_SAVE
                );
        }
    }

    /**
     * Code to be run before inserting to database
     * @param ConnectionInterface|null $con
     * @return bool
     */
    public function preInsert(?ConnectionInterface $con = null): bool
    {

        if (null !== $con
            && method_exists($con, 'getEventDispatcher')
            && null !== $con->getEventDispatcher()
        ) {
            $event = new OptionChoiceEvent($this);
            $con->getEventDispatcher()
                ->dispatch(
                    $event,
                    OptionChoiceEvent::PRE_INSERT
                );

            return !$event->isPropagationStopped();
        }

        return true;
    }

    /**
     * Code to be run after inserting to database
     * @param ConnectionInterface|null $con
     * @return void
     */
    public function postInsert(?ConnectionInterface $con = null): void
    {

        if (null !== $con
            && method_exists($con, 'getEventDispatcher')
            && null !== $con->getEventDispatcher()
        ) {
            $con->getEventDispatcher()
                ->dispatch(
                    new OptionChoiceEvent($this),
                    OptionChoiceEvent::POST_INSERT
                );
        }
    }

    /**
     * Code to be run before updating the object in database
     * @param ConnectionInterface|null $con
     * @return bool
     */
    public function preUpdate(?ConnectionInterface $con = null): bool
    {

        if (null !== $con
            && method_exists($con, 'getEventDispatcher')
            && null !== $con->getEventDispatcher()
        ) {
            $event = new OptionChoiceEvent($this);

            $con->getEventDispatcher()
                ->dispatch(
                    $event,
                    OptionChoiceEvent::PRE_UPDATE
                );

            return !$event->isPropagationStopped();
        }

        return true;
    }

    /**
     * Code to be run after updating the object in database
     * @param ConnectionInterface|null $con
     * @return void
     */
    public function postUpdate(?ConnectionInterface $con = null): void
    {

        if (null !== $con
            && method_exists($con, 'getEventDispatcher')
            && null !== $con->getEventDispatcher()
        ) {
            $con->getEventDispatcher()
                ->dispatch(
                    new OptionChoiceEvent($this),
                    OptionChoiceEvent::POST_UPDATE
                );
        }
    }

    /**
     * Code to be run before deleting the object in database
     * @param ConnectionInterface|null $con
     * @return bool
     */
    public function preDelete(?ConnectionInterface $con = null): bool
    {

        if (null !== $con
            && method_exists($con, 'getEventDispatcher')
            && null !== $con->getEventDispatcher()
        ) {
            $event = new OptionChoiceEvent($this);

            $con->getEventDispatcher()
                ->dispatch(
                    $event,
                    OptionChoiceEvent::PRE_DELETE
                );

            return !$event->isPropagationStopped();
        }

        return true;
    }

    /**
     * Code to be run after deleting the object in database
     * @param ConnectionInterface|null $con
     * @return void
     */
    public function postDelete(?ConnectionInterface $con = null): void
    {

        if (null !== $con
            && method_exists($con, 'getEventDispatcher')
            && null !== $con->getEventDispatcher()
        ) {
            $con->getEventDispatcher()
                ->dispatch(
                    new OptionChoiceEvent($this),
                    OptionChoiceEvent::POST_DELETE
                );
        }
    }


    /**
     * Derived method to catches calls to undefined methods.
     *
     * Provides magic import/export method support (fromXML()/toXML(), fromYAML()/toYAML(), etc.).
     * Allows to define default __call() behavior if you overwrite __call()
     *
     * @param string $name
     * @param mixed $params
     *
     * @return array|string
     */
    public function __call($name, $params)
    {
        if (0 === strpos($name, 'get')) {
            $virtualColumn = substr($name, 3);
            if ($this->hasVirtualColumn($virtualColumn)) {
                return $this->getVirtualColumn($virtualColumn);
            }

            $virtualColumn = lcfirst($virtualColumn);
            if ($this->hasVirtualColumn($virtualColumn)) {
                return $this->getVirtualColumn($virtualColumn);
            }
        }

        if (0 === strpos($name, 'from')) {
            $format = substr($name, 4);
            $inputData = $params[0];
            $keyType = $params[1] ?? TableMap::TYPE_PHPNAME;

            return $this->importFrom($format, $inputData, $keyType);
        }

        if (0 === strpos($name, 'to')) {
            $format = substr($name, 2);
            $includeLazyLoadColumns = $params[0] ?? true;
            $keyType = $params[1] ?? TableMap::TYPE_PHPNAME;

            return $this->exportTo($format, $includeLazyLoadColumns, $keyType);
        }

        throw new BadMethodCallException(sprintf('Call to undefined method: %s.', $name));
    }

}
