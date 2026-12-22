<?php

namespace Option\Model\Base;

use \DateTime;
use \Exception;
use \PDO;
use Option\Model\OptionCartItemOrderProduct as ChildOptionCartItemOrderProduct;
use Option\Model\OptionCartItemOrderProductQuery as ChildOptionCartItemOrderProductQuery;
use Option\Model\OptionFile as ChildOptionFile;
use Option\Model\OptionFileQuery as ChildOptionFileQuery;
use Option\Model\OptionProduct as ChildOptionProduct;
use Option\Model\OptionProductQuery as ChildOptionProductQuery;
use Option\Model\Event\OptionFileEvent;
use Option\Model\Map\OptionCartItemOrderProductTableMap;
use Option\Model\Map\OptionFileTableMap;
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
use Propel\Runtime\Util\PropelDateTime;

/**
 * Base class that represents a row from the 'option_file' table.
 *
 *
 *
 * @package    propel.generator.Option.Model.Base
 */
abstract class OptionFile implements ActiveRecordInterface
{
    /**
     * TableMap class name
     *
     * @var string
     */
    public const TABLE_MAP = '\\Option\\Model\\Map\\OptionFileTableMap';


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
     * The value for the token field.
     *
     * @var        string
     */
    protected ?string $token = null;

    /**
     * The value for the option_id field.
     *
     * @var        int|null
     */
    protected ?int $option_id = null;

    /**
     * The value for the original_name field.
     *
     * @var        string
     */
    protected ?string $original_name = null;

    /**
     * The value for the stored_name field.
     *
     * @var        string
     */
    protected ?string $stored_name = null;

    /**
     * The value for the mime_type field.
     *
     * @var        string
     */
    protected ?string $mime_type = null;

    /**
     * The value for the size field.
     *
     * Note: this column has a database default value of: 0
     * @var        int
     */
    protected ?int $size = null;

    /**
     * The value for the sender field.
     *
     * @var        string|null
     */
    protected ?string $sender = null;

    /**
     * The value for the created_at field.
     *
     * @var        DateTime|null
     */
    protected ?\DateTimeInterface $created_at = null;

    /**
     * The value for the updated_at field.
     *
     * @var        DateTime|null
     */
    protected ?\DateTimeInterface $updated_at = null;

    /**
     * @var        ChildOptionProduct
     */
    protected $aOptionProduct;

    /**
     * @var        ObjectCollection|ChildOptionCartItemOrderProduct[] Collection to store aggregation of ChildOptionCartItemOrderProduct objects.
     * @phpstan-var ObjectCollection&\Traversable<ChildOptionCartItemOrderProduct> Collection to store aggregation of ChildOptionCartItemOrderProduct objects.
     */
    protected $collOptionCartItemOrderProducts;
    protected $collOptionCartItemOrderProductsPartial;

    /**
     * Flag to prevent endless save loop, if this object is referenced
     * by another object which falls in this transaction.
     *
     * @var bool
     */
    protected $alreadyInSave = false;

    /**
     * An array of objects scheduled for deletion.
     * @var ObjectCollection|ChildOptionCartItemOrderProduct[]
     * @phpstan-var ObjectCollection&\Traversable<ChildOptionCartItemOrderProduct>
     */
    protected $optionCartItemOrderProductsScheduledForDeletion = null;

    /**
     * Applies default values to this object.
     * This method should be called from the object's constructor (or
     * equivalent initialization method).
     * @see __construct()
     */
    public function applyDefaultValues(): void
    {
        $this->size = 0;
    }

    /**
     * Initializes internal state of Option\Model\Base\OptionFile object.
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
     * Compares this with another <code>OptionFile</code> instance.  If
     * <code>obj</code> is an instance of <code>OptionFile</code>, delegates to
     * <code>equals(OptionFile)</code>.  Otherwise, returns <code>false</code>.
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
     * Get the [token] column value.
     *
     * @return string
     */
    public function getToken(): ?string
    {
        return $this->token;
    }

    /**
     * Get the [option_id] column value.
     *
     * @return int|null
     */
    public function getOptionId(): ?int
    {
        return $this->option_id;
    }

    /**
     * Get the [original_name] column value.
     *
     * @return string
     */
    public function getOriginalName(): ?string
    {
        return $this->original_name;
    }

    /**
     * Get the [stored_name] column value.
     *
     * @return string
     */
    public function getStoredName(): ?string
    {
        return $this->stored_name;
    }

    /**
     * Get the [mime_type] column value.
     *
     * @return string
     */
    public function getMimeType(): ?string
    {
        return $this->mime_type;
    }

    /**
     * Get the [size] column value.
     *
     * @return int
     */
    public function getSize(): ?int
    {
        return $this->size;
    }

    /**
     * Get the [sender] column value.
     *
     * @return string|null
     */
    public function getSender(): ?string
    {
        return $this->sender;
    }

    /**
     * Get the [optionally formatted] temporal [created_at] column value.
     *
     *
     * @param string|null $format The date/time format string (either date()-style or strftime()-style).
     *   If format is NULL, then the raw DateTime object will be returned.
     *
     * @return string|DateTime|null Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00.
     *
     * @throws \Propel\Runtime\Exception\PropelException - if unable to parse/validate the date/time value.
     *
     * @psalm-return ($format is null ? DateTime|null : string|null)
     */
    public function getCreatedAt(?string $format = null): string|\DateTimeInterface|null
    {
        if ($format === null) {
            return $this->created_at;
        } else {
            return $this->created_at instanceof \DateTimeInterface ? $this->created_at->format($format) : null;
        }
    }

    /**
     * Get the [optionally formatted] temporal [updated_at] column value.
     *
     *
     * @param string|null $format The date/time format string (either date()-style or strftime()-style).
     *   If format is NULL, then the raw DateTime object will be returned.
     *
     * @return string|DateTime|null Formatted date/time value as string or DateTime object (if format is NULL), NULL if column is NULL, and 0 if column value is 0000-00-00 00:00:00.
     *
     * @throws \Propel\Runtime\Exception\PropelException - if unable to parse/validate the date/time value.
     *
     * @psalm-return ($format is null ? DateTime|null : string|null)
     */
    public function getUpdatedAt(?string $format = null): string|\DateTimeInterface|null
    {
        if ($format === null) {
            return $this->updated_at;
        } else {
            return $this->updated_at instanceof \DateTimeInterface ? $this->updated_at->format($format) : null;
        }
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
            $this->modifiedColumns[OptionFileTableMap::COL_ID] = true;
        }

        return $this;
    }

    /**
     * Set the value of [token] column.
     *
     * @param string $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setToken(?string $v = null): static
    {
        if ($v !== null) {
            $v = (string) $v;
        }

        if ($this->token !== $v) {
            $this->token = $v;
            $this->modifiedColumns[OptionFileTableMap::COL_TOKEN] = true;
        }

        return $this;
    }

    /**
     * Set the value of [option_id] column.
     *
     * @param int|null $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setOptionId(?int $v = null): static
    {
        if ($v !== null) {
            $v = (int) $v;
        }

        if ($this->option_id !== $v) {
            $this->option_id = $v;
            $this->modifiedColumns[OptionFileTableMap::COL_OPTION_ID] = true;
        }

        if ($this->aOptionProduct !== null && $this->aOptionProduct->getId() !== $v) {
            $this->aOptionProduct = null;
        }

        return $this;
    }

    /**
     * Set the value of [original_name] column.
     *
     * @param string $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setOriginalName(?string $v = null): static
    {
        if ($v !== null) {
            $v = (string) $v;
        }

        if ($this->original_name !== $v) {
            $this->original_name = $v;
            $this->modifiedColumns[OptionFileTableMap::COL_ORIGINAL_NAME] = true;
        }

        return $this;
    }

    /**
     * Set the value of [stored_name] column.
     *
     * @param string $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setStoredName(?string $v = null): static
    {
        if ($v !== null) {
            $v = (string) $v;
        }

        if ($this->stored_name !== $v) {
            $this->stored_name = $v;
            $this->modifiedColumns[OptionFileTableMap::COL_STORED_NAME] = true;
        }

        return $this;
    }

    /**
     * Set the value of [mime_type] column.
     *
     * @param string $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setMimeType(?string $v = null): static
    {
        if ($v !== null) {
            $v = (string) $v;
        }

        if ($this->mime_type !== $v) {
            $this->mime_type = $v;
            $this->modifiedColumns[OptionFileTableMap::COL_MIME_TYPE] = true;
        }

        return $this;
    }

    /**
     * Set the value of [size] column.
     *
     * @param int $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setSize(?int $v = null): static
    {
        if ($v !== null) {
            $v = (int) $v;
        }

        if ($this->size !== $v) {
            $this->size = $v;
            $this->modifiedColumns[OptionFileTableMap::COL_SIZE] = true;
        }

        return $this;
    }

    /**
     * Set the value of [sender] column.
     *
     * @param string|null $v New value
     * @return $this The current object (for fluent API support)
     */
    public function setSender(?string $v = null): static
    {
        if ($v !== null) {
            $v = (string) $v;
        }

        if ($this->sender !== $v) {
            $this->sender = $v;
            $this->modifiedColumns[OptionFileTableMap::COL_SENDER] = true;
        }

        return $this;
    }

    /**
     * Sets the value of [created_at] column to a normalized version of the date/time value specified.
     *
     * @param string|integer|\DateTimeInterface|null $v string, integer (timestamp), or \DateTimeInterface value.
     *               Empty strings are treated as NULL.
     * @return $this The current object (for fluent API support)
     */
    public function setCreatedAt(string|int|\DateTimeInterface|null $v = null): static
    {
        $dt = PropelDateTime::newInstance($v, null, 'DateTime');
        if ($this->created_at !== null || $dt !== null) {
            if ($this->created_at === null || $dt === null || $dt->format("Y-m-d H:i:s.u") !== $this->created_at->format("Y-m-d H:i:s.u")) {
                $this->created_at = $dt === null ? null : clone $dt;
                $this->modifiedColumns[OptionFileTableMap::COL_CREATED_AT] = true;
            }
        } // if either are not null

        return $this;
    }

    /**
     * Sets the value of [updated_at] column to a normalized version of the date/time value specified.
     *
     * @param string|integer|\DateTimeInterface|null $v string, integer (timestamp), or \DateTimeInterface value.
     *               Empty strings are treated as NULL.
     * @return $this The current object (for fluent API support)
     */
    public function setUpdatedAt(string|int|\DateTimeInterface|null $v = null): static
    {
        $dt = PropelDateTime::newInstance($v, null, 'DateTime');
        if ($this->updated_at !== null || $dt !== null) {
            if ($this->updated_at === null || $dt === null || $dt->format("Y-m-d H:i:s.u") !== $this->updated_at->format("Y-m-d H:i:s.u")) {
                $this->updated_at = $dt === null ? null : clone $dt;
                $this->modifiedColumns[OptionFileTableMap::COL_UPDATED_AT] = true;
            }
        } // if either are not null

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
            if ($this->size !== 0) {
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

            $col = $row[TableMap::TYPE_NUM == $indexType ? 0 + $startcol : OptionFileTableMap::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)];
            $this->id = (null !== $col) ? (int) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 1 + $startcol : OptionFileTableMap::translateFieldName('Token', TableMap::TYPE_PHPNAME, $indexType)];
            $this->token = (null !== $col) ? (string) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 2 + $startcol : OptionFileTableMap::translateFieldName('OptionId', TableMap::TYPE_PHPNAME, $indexType)];
            $this->option_id = (null !== $col) ? (int) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 3 + $startcol : OptionFileTableMap::translateFieldName('OriginalName', TableMap::TYPE_PHPNAME, $indexType)];
            $this->original_name = (null !== $col) ? (string) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 4 + $startcol : OptionFileTableMap::translateFieldName('StoredName', TableMap::TYPE_PHPNAME, $indexType)];
            $this->stored_name = (null !== $col) ? (string) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 5 + $startcol : OptionFileTableMap::translateFieldName('MimeType', TableMap::TYPE_PHPNAME, $indexType)];
            $this->mime_type = (null !== $col) ? (string) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 6 + $startcol : OptionFileTableMap::translateFieldName('Size', TableMap::TYPE_PHPNAME, $indexType)];
            $this->size = (null !== $col) ? (int) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 7 + $startcol : OptionFileTableMap::translateFieldName('Sender', TableMap::TYPE_PHPNAME, $indexType)];
            $this->sender = (null !== $col) ? (string) $col : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 8 + $startcol : OptionFileTableMap::translateFieldName('CreatedAt', TableMap::TYPE_PHPNAME, $indexType)];
            if ($col === '0000-00-00 00:00:00') {
                $col = null;
            }
            $this->created_at = (null !== $col) ? PropelDateTime::newInstance($col, null, 'DateTime') : null;

            $col = $row[TableMap::TYPE_NUM == $indexType ? 9 + $startcol : OptionFileTableMap::translateFieldName('UpdatedAt', TableMap::TYPE_PHPNAME, $indexType)];
            if ($col === '0000-00-00 00:00:00') {
                $col = null;
            }
            $this->updated_at = (null !== $col) ? PropelDateTime::newInstance($col, null, 'DateTime') : null;

            $this->resetModified();
            $this->setNew(false);

            if ($rehydrate) {
                $this->ensureConsistency();
            }

            return $startcol + 10; // 10 = OptionFileTableMap::NUM_HYDRATE_COLUMNS.

        } catch (Exception $e) {
            throw new PropelException(sprintf('Error populating %s object', '\\Option\\Model\\OptionFile'), 0, $e);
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
            $con = Propel::getServiceContainer()->getReadConnection(OptionFileTableMap::DATABASE_NAME);
        }

        // We don't need to alter the object instance pool; we're just modifying this instance
        // already in the pool.

        $dataFetcher = ChildOptionFileQuery::create(null, $this->buildPkeyCriteria())->setFormatter(ModelCriteria::FORMAT_STATEMENT)->find($con);
        $row = $dataFetcher->fetch();
        $dataFetcher->close();
        if (!$row) {
            throw new PropelException('Cannot find matching row in the database to reload object values.');
        }
        $this->hydrate($row, 0, true, $dataFetcher->getIndexType()); // rehydrate

        if ($deep) {  // also de-associate any related objects?

            $this->aOptionProduct = null;
            $this->collOptionCartItemOrderProducts = null;

        } // if (deep)
    }

    /**
     * Removes this object from datastore and sets delete attribute.
     *
     * @param ConnectionInterface $con
     * @return void
     * @throws \Propel\Runtime\Exception\PropelException
     * @see OptionFile::setDeleted()
     * @see OptionFile::isDeleted()
     */
    public function delete(?ConnectionInterface $con = null): void
    {
        if ($this->isDeleted()) {
            throw new PropelException("This object has already been deleted.");
        }

        if ($con === null) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionFileTableMap::DATABASE_NAME);
        }

        $con->transaction(function () use ($con) {
            $deleteQuery = ChildOptionFileQuery::create()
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
            $con = Propel::getServiceContainer()->getWriteConnection(OptionFileTableMap::DATABASE_NAME);
        }

        return $con->transaction(function () use ($con) {
            $ret = $this->preSave($con);
            $isInsert = $this->isNew();
            if ($isInsert) {
                $ret = $ret && $this->preInsert($con);
                // timestampable behavior
                $mtime = microtime(true);
                if (!$this->isColumnModified(OptionFileTableMap::COL_CREATED_AT)) {
                    $this->setCreatedAt(PropelDateTime::createHighPrecision(PropelDateTime::formatMicrotime($mtime), 'DateTime'));
                }
                if (!$this->isColumnModified(OptionFileTableMap::COL_UPDATED_AT)) {
                    $this->setUpdatedAt(PropelDateTime::createHighPrecision(PropelDateTime::formatMicrotime($mtime), 'DateTime'));
                }
            } else {
                $ret = $ret && $this->preUpdate($con);
                // timestampable behavior
                if ($this->isModified() && !$this->isColumnModified(OptionFileTableMap::COL_UPDATED_AT)) {
                    $this->setUpdatedAt(PropelDateTime::createHighPrecision(null, 'DateTime'));
                }
            }
            if ($ret) {
                $affectedRows = $this->doSave($con);
                if ($isInsert) {
                    $this->postInsert($con);
                } else {
                    $this->postUpdate($con);
                }
                $this->postSave($con);
                OptionFileTableMap::addInstanceToPool($this);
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

            if ($this->optionCartItemOrderProductsScheduledForDeletion !== null) {
                if (!$this->optionCartItemOrderProductsScheduledForDeletion->isEmpty()) {
                    foreach ($this->optionCartItemOrderProductsScheduledForDeletion as $optionCartItemOrderProduct) {
                        // need to save related object because we set the relation to null
                        $optionCartItemOrderProduct->save($con);
                    }
                    $this->optionCartItemOrderProductsScheduledForDeletion = null;
                }
            }

            if ($this->collOptionCartItemOrderProducts !== null) {
                foreach ($this->collOptionCartItemOrderProducts as $referrerFK) {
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

        $this->modifiedColumns[OptionFileTableMap::COL_ID] = true;
        if (null !== $this->id) {
            throw new PropelException('Cannot insert a value for auto-increment primary key (' . OptionFileTableMap::COL_ID . ')');
        }

         // check the columns in natural order for more readable SQL queries
        if ($this->isColumnModified(OptionFileTableMap::COL_ID)) {
            $modifiedColumns[':p' . $index++]  = '`id`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_TOKEN)) {
            $modifiedColumns[':p' . $index++]  = '`token`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_OPTION_ID)) {
            $modifiedColumns[':p' . $index++]  = '`option_id`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_ORIGINAL_NAME)) {
            $modifiedColumns[':p' . $index++]  = '`original_name`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_STORED_NAME)) {
            $modifiedColumns[':p' . $index++]  = '`stored_name`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_MIME_TYPE)) {
            $modifiedColumns[':p' . $index++]  = '`mime_type`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_SIZE)) {
            $modifiedColumns[':p' . $index++]  = '`size`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_SENDER)) {
            $modifiedColumns[':p' . $index++]  = '`sender`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_CREATED_AT)) {
            $modifiedColumns[':p' . $index++]  = '`created_at`';
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_UPDATED_AT)) {
            $modifiedColumns[':p' . $index++]  = '`updated_at`';
        }

        $sql = sprintf(
            'INSERT INTO `option_file` (%s) VALUES (%s)',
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
                    case '`token`':
                        $stmt->bindValue($identifier, $this->token, PDO::PARAM_STR);

                        break;
                    case '`option_id`':
                        $stmt->bindValue($identifier, $this->option_id, PDO::PARAM_INT);

                        break;
                    case '`original_name`':
                        $stmt->bindValue($identifier, $this->original_name, PDO::PARAM_STR);

                        break;
                    case '`stored_name`':
                        $stmt->bindValue($identifier, $this->stored_name, PDO::PARAM_STR);

                        break;
                    case '`mime_type`':
                        $stmt->bindValue($identifier, $this->mime_type, PDO::PARAM_STR);

                        break;
                    case '`size`':
                        $stmt->bindValue($identifier, $this->size, PDO::PARAM_INT);

                        break;
                    case '`sender`':
                        $stmt->bindValue($identifier, $this->sender, PDO::PARAM_STR);

                        break;
                    case '`created_at`':
                        $stmt->bindValue($identifier, $this->created_at ? $this->created_at->format("Y-m-d H:i:s.u") : null, PDO::PARAM_STR);

                        break;
                    case '`updated_at`':
                        $stmt->bindValue($identifier, $this->updated_at ? $this->updated_at->format("Y-m-d H:i:s.u") : null, PDO::PARAM_STR);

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
        $pos = OptionFileTableMap::translateFieldName($name, $type, TableMap::TYPE_NUM);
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
                return $this->getToken();

            case 2:
                return $this->getOptionId();

            case 3:
                return $this->getOriginalName();

            case 4:
                return $this->getStoredName();

            case 5:
                return $this->getMimeType();

            case 6:
                return $this->getSize();

            case 7:
                return $this->getSender();

            case 8:
                return $this->getCreatedAt();

            case 9:
                return $this->getUpdatedAt();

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
        if (isset($alreadyDumpedObjects['OptionFile'][$this->hashCode()])) {
            return ['*RECURSION*'];
        }
        $alreadyDumpedObjects['OptionFile'][$this->hashCode()] = true;
        $keys = OptionFileTableMap::getFieldNames($keyType);
        $result = [
            $keys[0] => $this->getId(),
            $keys[1] => $this->getToken(),
            $keys[2] => $this->getOptionId(),
            $keys[3] => $this->getOriginalName(),
            $keys[4] => $this->getStoredName(),
            $keys[5] => $this->getMimeType(),
            $keys[6] => $this->getSize(),
            $keys[7] => $this->getSender(),
            $keys[8] => $this->getCreatedAt(),
            $keys[9] => $this->getUpdatedAt(),
        ];
        if ($result[$keys[8]] instanceof \DateTimeInterface) {
            $result[$keys[8]] = $result[$keys[8]]->format('Y-m-d H:i:s.u');
        }

        if ($result[$keys[9]] instanceof \DateTimeInterface) {
            $result[$keys[9]] = $result[$keys[9]]->format('Y-m-d H:i:s.u');
        }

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
            if (null !== $this->collOptionCartItemOrderProducts) {

                switch ($keyType) {
                    case TableMap::TYPE_CAMELNAME:
                        $key = 'optionCartItemOrderProducts';
                        break;
                    case TableMap::TYPE_FIELDNAME:
                        $key = 'option_cart_item_order_products';
                        break;
                    default:
                        $key = 'OptionCartItemOrderProducts';
                }

                $result[$key] = $this->collOptionCartItemOrderProducts->toArray(null, false, $keyType, $includeLazyLoadColumns, $alreadyDumpedObjects);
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
        $pos = OptionFileTableMap::translateFieldName($name, $type, TableMap::TYPE_NUM);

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
                $this->setToken($value);
                break;
            case 2:
                $this->setOptionId($value);
                break;
            case 3:
                $this->setOriginalName($value);
                break;
            case 4:
                $this->setStoredName($value);
                break;
            case 5:
                $this->setMimeType($value);
                break;
            case 6:
                $this->setSize($value);
                break;
            case 7:
                $this->setSender($value);
                break;
            case 8:
                $this->setCreatedAt($value);
                break;
            case 9:
                $this->setUpdatedAt($value);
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
        $keys = OptionFileTableMap::getFieldNames($keyType);

        if (array_key_exists($keys[0], $arr)) {
            $this->setId($arr[$keys[0]]);
        }
        if (array_key_exists($keys[1], $arr)) {
            $this->setToken($arr[$keys[1]]);
        }
        if (array_key_exists($keys[2], $arr)) {
            $this->setOptionId($arr[$keys[2]]);
        }
        if (array_key_exists($keys[3], $arr)) {
            $this->setOriginalName($arr[$keys[3]]);
        }
        if (array_key_exists($keys[4], $arr)) {
            $this->setStoredName($arr[$keys[4]]);
        }
        if (array_key_exists($keys[5], $arr)) {
            $this->setMimeType($arr[$keys[5]]);
        }
        if (array_key_exists($keys[6], $arr)) {
            $this->setSize($arr[$keys[6]]);
        }
        if (array_key_exists($keys[7], $arr)) {
            $this->setSender($arr[$keys[7]]);
        }
        if (array_key_exists($keys[8], $arr)) {
            $this->setCreatedAt($arr[$keys[8]]);
        }
        if (array_key_exists($keys[9], $arr)) {
            $this->setUpdatedAt($arr[$keys[9]]);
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
        $criteria = new Criteria(OptionFileTableMap::DATABASE_NAME);

        if ($this->isColumnModified(OptionFileTableMap::COL_ID)) {
            $criteria->add(OptionFileTableMap::COL_ID, $this->id);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_TOKEN)) {
            $criteria->add(OptionFileTableMap::COL_TOKEN, $this->token);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_OPTION_ID)) {
            $criteria->add(OptionFileTableMap::COL_OPTION_ID, $this->option_id);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_ORIGINAL_NAME)) {
            $criteria->add(OptionFileTableMap::COL_ORIGINAL_NAME, $this->original_name);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_STORED_NAME)) {
            $criteria->add(OptionFileTableMap::COL_STORED_NAME, $this->stored_name);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_MIME_TYPE)) {
            $criteria->add(OptionFileTableMap::COL_MIME_TYPE, $this->mime_type);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_SIZE)) {
            $criteria->add(OptionFileTableMap::COL_SIZE, $this->size);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_SENDER)) {
            $criteria->add(OptionFileTableMap::COL_SENDER, $this->sender);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_CREATED_AT)) {
            $criteria->add(OptionFileTableMap::COL_CREATED_AT, $this->created_at);
        }
        if ($this->isColumnModified(OptionFileTableMap::COL_UPDATED_AT)) {
            $criteria->add(OptionFileTableMap::COL_UPDATED_AT, $this->updated_at);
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
        $criteria = ChildOptionFileQuery::create();
        $criteria->add(OptionFileTableMap::COL_ID, $this->id);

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
     * @param object $copyObj An object of \Option\Model\OptionFile (or compatible) type.
     * @param bool $deepCopy Whether to also copy all rows that refer (by fkey) to the current row.
     * @param bool $makeNew Whether to reset autoincrement PKs and make the object new.
     * @throws \Propel\Runtime\Exception\PropelException
     * @return void
     */
    public function copyInto(object $copyObj, bool $deepCopy = false, bool $makeNew = true): void
    {
        $copyObj->setToken($this->getToken());
        $copyObj->setOptionId($this->getOptionId());
        $copyObj->setOriginalName($this->getOriginalName());
        $copyObj->setStoredName($this->getStoredName());
        $copyObj->setMimeType($this->getMimeType());
        $copyObj->setSize($this->getSize());
        $copyObj->setSender($this->getSender());
        $copyObj->setCreatedAt($this->getCreatedAt());
        $copyObj->setUpdatedAt($this->getUpdatedAt());

        if ($deepCopy) {
            // important: temporarily setNew(false) because this affects the behavior of
            // the getter/setter methods for fkey referrer objects.
            $copyObj->setNew(false);

            foreach ($this->getOptionCartItemOrderProducts() as $relObj) {
                if ($relObj !== $this) {  // ensure that we don't try to copy a reference to ourselves
                    $copyObj->addOptionCartItemOrderProduct($relObj->copy($deepCopy));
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
     * @return \Option\Model\OptionFile Clone of current object.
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
     * @param ChildOptionProduct|null $v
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
            $v->addOptionFile($this);
        }


        return $this;
    }


    /**
     * Get the associated ChildOptionProduct object
     *
     * @param ConnectionInterface $con Optional Connection object.
     * @return ChildOptionProduct|null The associated ChildOptionProduct object.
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
                $this->aOptionProduct->addOptionFiles($this);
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
        if ('OptionCartItemOrderProduct' === $relationName) {
            $this->initOptionCartItemOrderProducts();
            return;
        }
    }

    /**
     * Clears out the collOptionCartItemOrderProducts collection
     *
     * This does not modify the database; however, it will remove any associated objects, causing
     * them to be refetched by subsequent calls to accessor method.
     *
     * @return $this
     * @see addOptionCartItemOrderProducts()
     */
    public function clearOptionCartItemOrderProducts()
    {
        $this->collOptionCartItemOrderProducts = null; // important to set this to NULL since that means it is uninitialized

        return $this;
    }

    /**
     * Reset is the collOptionCartItemOrderProducts collection loaded partially.
     *
     * @return void
     */
    public function resetPartialOptionCartItemOrderProducts($v = true): void
    {
        $this->collOptionCartItemOrderProductsPartial = $v;
    }

    /**
     * Initializes the collOptionCartItemOrderProducts collection.
     *
     * By default this just sets the collOptionCartItemOrderProducts collection to an empty array (like clearcollOptionCartItemOrderProducts());
     * however, you may wish to override this method in your stub class to provide setting appropriate
     * to your application -- for example, setting the initial array to the values stored in database.
     *
     * @param bool $overrideExisting If set to true, the method call initializes
     *                                        the collection even if it is not empty
     *
     * @return void
     */
    public function initOptionCartItemOrderProducts(bool $overrideExisting = true): void
    {
        if (null !== $this->collOptionCartItemOrderProducts && !$overrideExisting) {
            return;
        }

        $collectionClassName = OptionCartItemOrderProductTableMap::getTableMap()->getCollectionClassName();

        $this->collOptionCartItemOrderProducts = new $collectionClassName;
        $this->collOptionCartItemOrderProducts->setModel('\Option\Model\OptionCartItemOrderProduct');
    }

    /**
     * Gets an array of ChildOptionCartItemOrderProduct objects which contain a foreign key that references this object.
     *
     * If the $criteria is not null, it is used to always fetch the results from the database.
     * Otherwise the results are fetched from the database the first time, then cached.
     * Next time the same method is called without $criteria, the cached collection is returned.
     * If this ChildOptionFile is new, it will return
     * an empty collection or the current collection; the criteria is ignored on a new object.
     *
     * @param Criteria $criteria optional Criteria object to narrow the query
     * @param ConnectionInterface $con optional connection object
     * @return ObjectCollection|ChildOptionCartItemOrderProduct[] List of ChildOptionCartItemOrderProduct objects
     * @phpstan-return ObjectCollection&\Traversable<ChildOptionCartItemOrderProduct> List of ChildOptionCartItemOrderProduct objects
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function getOptionCartItemOrderProducts(?Criteria $criteria = null, ?ConnectionInterface $con = null)
    {
        $partial = $this->collOptionCartItemOrderProductsPartial && !$this->isNew();
        if (null === $this->collOptionCartItemOrderProducts || null !== $criteria || $partial) {
            if ($this->isNew()) {
                // return empty collection
                if (null === $this->collOptionCartItemOrderProducts) {
                    $this->initOptionCartItemOrderProducts();
                } else {
                    $collectionClassName = OptionCartItemOrderProductTableMap::getTableMap()->getCollectionClassName();

                    $collOptionCartItemOrderProducts = new $collectionClassName;
                    $collOptionCartItemOrderProducts->setModel('\Option\Model\OptionCartItemOrderProduct');

                    return $collOptionCartItemOrderProducts;
                }
            } else {
                $collOptionCartItemOrderProducts = ChildOptionCartItemOrderProductQuery::create(null, $criteria)
                    ->filterByOptionFile($this)
                    ->find($con);

                if (null !== $criteria) {
                    if (false !== $this->collOptionCartItemOrderProductsPartial && count($collOptionCartItemOrderProducts)) {
                        $this->initOptionCartItemOrderProducts(false);

                        foreach ($collOptionCartItemOrderProducts as $obj) {
                            if (false == $this->collOptionCartItemOrderProducts->contains($obj)) {
                                $this->collOptionCartItemOrderProducts->append($obj);
                            }
                        }

                        $this->collOptionCartItemOrderProductsPartial = true;
                    }

                    return $collOptionCartItemOrderProducts;
                }

                if ($partial && $this->collOptionCartItemOrderProducts) {
                    foreach ($this->collOptionCartItemOrderProducts as $obj) {
                        if ($obj->isNew()) {
                            $collOptionCartItemOrderProducts[] = $obj;
                        }
                    }
                }

                $this->collOptionCartItemOrderProducts = $collOptionCartItemOrderProducts;
                $this->collOptionCartItemOrderProductsPartial = false;
            }
        }

        return $this->collOptionCartItemOrderProducts;
    }

    /**
     * Sets a collection of ChildOptionCartItemOrderProduct objects related by a one-to-many relationship
     * to the current object.
     * It will also schedule objects for deletion based on a diff between old objects (aka persisted)
     * and new objects from the given Propel collection.
     *
     * @param Collection $optionCartItemOrderProducts A Propel collection.
     * @param ConnectionInterface $con Optional connection object
     * @return $this The current object (for fluent API support)
     */
    public function setOptionCartItemOrderProducts(Collection $optionCartItemOrderProducts, ?ConnectionInterface $con = null)
    {
        /** @var ChildOptionCartItemOrderProduct[] $optionCartItemOrderProductsToDelete */
        $optionCartItemOrderProductsToDelete = $this->getOptionCartItemOrderProducts(new Criteria(), $con)->diff($optionCartItemOrderProducts);


        $this->optionCartItemOrderProductsScheduledForDeletion = $optionCartItemOrderProductsToDelete;

        foreach ($optionCartItemOrderProductsToDelete as $optionCartItemOrderProductRemoved) {
            $optionCartItemOrderProductRemoved->setOptionFile(null);
        }

        $this->collOptionCartItemOrderProducts = null;
        foreach ($optionCartItemOrderProducts as $optionCartItemOrderProduct) {
            $this->addOptionCartItemOrderProduct($optionCartItemOrderProduct);
        }

        $this->collOptionCartItemOrderProducts = $optionCartItemOrderProducts;
        $this->collOptionCartItemOrderProductsPartial = false;

        return $this;
    }

    /**
     * Returns the number of related OptionCartItemOrderProduct objects.
     *
     * @param Criteria $criteria
     * @param bool $distinct
     * @param ConnectionInterface $con
     * @return int Count of related OptionCartItemOrderProduct objects.
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function countOptionCartItemOrderProducts(?Criteria $criteria = null, bool $distinct = false, ?ConnectionInterface $con = null): int
    {
        $partial = $this->collOptionCartItemOrderProductsPartial && !$this->isNew();
        if (null === $this->collOptionCartItemOrderProducts || null !== $criteria || $partial) {
            if ($this->isNew() && null === $this->collOptionCartItemOrderProducts) {
                return 0;
            }

            if ($partial && !$criteria) {
                return count($this->getOptionCartItemOrderProducts());
            }

            $query = ChildOptionCartItemOrderProductQuery::create(null, $criteria);
            if ($distinct) {
                $query->distinct();
            }

            return $query
                ->filterByOptionFile($this)
                ->count($con);
        }

        return count($this->collOptionCartItemOrderProducts);
    }

    /**
     * Method called to associate a ChildOptionCartItemOrderProduct object to this object
     * through the ChildOptionCartItemOrderProduct foreign key attribute.
     *
     * @param ChildOptionCartItemOrderProduct $l ChildOptionCartItemOrderProduct
     * @return $this The current object (for fluent API support)
     */
    public function addOptionCartItemOrderProduct(ChildOptionCartItemOrderProduct $l)
    {
        if ($this->collOptionCartItemOrderProducts === null) {
            $this->initOptionCartItemOrderProducts();
            $this->collOptionCartItemOrderProductsPartial = true;
        }

        if (!$this->collOptionCartItemOrderProducts->contains($l)) {
            $this->doAddOptionCartItemOrderProduct($l);

            if ($this->optionCartItemOrderProductsScheduledForDeletion and $this->optionCartItemOrderProductsScheduledForDeletion->contains($l)) {
                $this->optionCartItemOrderProductsScheduledForDeletion->remove($this->optionCartItemOrderProductsScheduledForDeletion->search($l));
            }
        }

        return $this;
    }

    /**
     * @param ChildOptionCartItemOrderProduct $optionCartItemOrderProduct The ChildOptionCartItemOrderProduct object to add.
     */
    protected function doAddOptionCartItemOrderProduct(ChildOptionCartItemOrderProduct $optionCartItemOrderProduct): void
    {
        $this->collOptionCartItemOrderProducts[]= $optionCartItemOrderProduct;
        $optionCartItemOrderProduct->setOptionFile($this);
    }

    /**
     * @param ChildOptionCartItemOrderProduct $optionCartItemOrderProduct The ChildOptionCartItemOrderProduct object to remove.
     * @return $this The current object (for fluent API support)
     */
    public function removeOptionCartItemOrderProduct(ChildOptionCartItemOrderProduct $optionCartItemOrderProduct)
    {
        if ($this->getOptionCartItemOrderProducts()->contains($optionCartItemOrderProduct)) {
            $pos = $this->collOptionCartItemOrderProducts->search($optionCartItemOrderProduct);
            $this->collOptionCartItemOrderProducts->remove($pos);
            if (null === $this->optionCartItemOrderProductsScheduledForDeletion) {
                $this->optionCartItemOrderProductsScheduledForDeletion = clone $this->collOptionCartItemOrderProducts;
                $this->optionCartItemOrderProductsScheduledForDeletion->clear();
            }
            $this->optionCartItemOrderProductsScheduledForDeletion[]= $optionCartItemOrderProduct;
            $optionCartItemOrderProduct->setOptionFile(null);
        }

        return $this;
    }


    /**
     * If this collection has already been initialized with
     * an identical criteria, it returns the collection.
     * Otherwise if this OptionFile is new, it will return
     * an empty collection; or if this OptionFile has previously
     * been saved, it will retrieve related OptionCartItemOrderProducts from storage.
     *
     * This method is protected by default in order to keep the public
     * api reasonable.  You can provide public methods for those you
     * actually need in OptionFile.
     *
     * @param Criteria $criteria optional Criteria object to narrow the query
     * @param ConnectionInterface $con optional connection object
     * @param string $joinBehavior optional join type to use (defaults to Criteria::LEFT_JOIN)
     * @return ObjectCollection|ChildOptionCartItemOrderProduct[] List of ChildOptionCartItemOrderProduct objects
     * @phpstan-return ObjectCollection&\Traversable<ChildOptionCartItemOrderProduct}> List of ChildOptionCartItemOrderProduct objects
     */
    public function getOptionCartItemOrderProductsJoinCartItem(?Criteria $criteria = null, ?ConnectionInterface $con = null, $joinBehavior = Criteria::LEFT_JOIN)
    {
        $query = ChildOptionCartItemOrderProductQuery::create(null, $criteria);
        $query->joinWith('CartItem', $joinBehavior);

        return $this->getOptionCartItemOrderProducts($query, $con);
    }


    /**
     * If this collection has already been initialized with
     * an identical criteria, it returns the collection.
     * Otherwise if this OptionFile is new, it will return
     * an empty collection; or if this OptionFile has previously
     * been saved, it will retrieve related OptionCartItemOrderProducts from storage.
     *
     * This method is protected by default in order to keep the public
     * api reasonable.  You can provide public methods for those you
     * actually need in OptionFile.
     *
     * @param Criteria $criteria optional Criteria object to narrow the query
     * @param ConnectionInterface $con optional connection object
     * @param string $joinBehavior optional join type to use (defaults to Criteria::LEFT_JOIN)
     * @return ObjectCollection|ChildOptionCartItemOrderProduct[] List of ChildOptionCartItemOrderProduct objects
     * @phpstan-return ObjectCollection&\Traversable<ChildOptionCartItemOrderProduct}> List of ChildOptionCartItemOrderProduct objects
     */
    public function getOptionCartItemOrderProductsJoinProductAvailableOption(?Criteria $criteria = null, ?ConnectionInterface $con = null, $joinBehavior = Criteria::LEFT_JOIN)
    {
        $query = ChildOptionCartItemOrderProductQuery::create(null, $criteria);
        $query->joinWith('ProductAvailableOption', $joinBehavior);

        return $this->getOptionCartItemOrderProducts($query, $con);
    }


    /**
     * If this collection has already been initialized with
     * an identical criteria, it returns the collection.
     * Otherwise if this OptionFile is new, it will return
     * an empty collection; or if this OptionFile has previously
     * been saved, it will retrieve related OptionCartItemOrderProducts from storage.
     *
     * This method is protected by default in order to keep the public
     * api reasonable.  You can provide public methods for those you
     * actually need in OptionFile.
     *
     * @param Criteria $criteria optional Criteria object to narrow the query
     * @param ConnectionInterface $con optional connection object
     * @param string $joinBehavior optional join type to use (defaults to Criteria::LEFT_JOIN)
     * @return ObjectCollection|ChildOptionCartItemOrderProduct[] List of ChildOptionCartItemOrderProduct objects
     * @phpstan-return ObjectCollection&\Traversable<ChildOptionCartItemOrderProduct}> List of ChildOptionCartItemOrderProduct objects
     */
    public function getOptionCartItemOrderProductsJoinOrderProductRelatedByOrderProductId(?Criteria $criteria = null, ?ConnectionInterface $con = null, $joinBehavior = Criteria::LEFT_JOIN)
    {
        $query = ChildOptionCartItemOrderProductQuery::create(null, $criteria);
        $query->joinWith('OrderProductRelatedByOrderProductId', $joinBehavior);

        return $this->getOptionCartItemOrderProducts($query, $con);
    }


    /**
     * If this collection has already been initialized with
     * an identical criteria, it returns the collection.
     * Otherwise if this OptionFile is new, it will return
     * an empty collection; or if this OptionFile has previously
     * been saved, it will retrieve related OptionCartItemOrderProducts from storage.
     *
     * This method is protected by default in order to keep the public
     * api reasonable.  You can provide public methods for those you
     * actually need in OptionFile.
     *
     * @param Criteria $criteria optional Criteria object to narrow the query
     * @param ConnectionInterface $con optional connection object
     * @param string $joinBehavior optional join type to use (defaults to Criteria::LEFT_JOIN)
     * @return ObjectCollection|ChildOptionCartItemOrderProduct[] List of ChildOptionCartItemOrderProduct objects
     * @phpstan-return ObjectCollection&\Traversable<ChildOptionCartItemOrderProduct}> List of ChildOptionCartItemOrderProduct objects
     */
    public function getOptionCartItemOrderProductsJoinOrderProductRelatedByOptionOrderProductId(?Criteria $criteria = null, ?ConnectionInterface $con = null, $joinBehavior = Criteria::LEFT_JOIN)
    {
        $query = ChildOptionCartItemOrderProductQuery::create(null, $criteria);
        $query->joinWith('OrderProductRelatedByOptionOrderProductId', $joinBehavior);

        return $this->getOptionCartItemOrderProducts($query, $con);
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
            $this->aOptionProduct->removeOptionFile($this);
        }
        $this->id = null;
        $this->token = null;
        $this->option_id = null;
        $this->original_name = null;
        $this->stored_name = null;
        $this->mime_type = null;
        $this->size = null;
        $this->sender = null;
        $this->created_at = null;
        $this->updated_at = null;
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
            if ($this->collOptionCartItemOrderProducts) {
                foreach ($this->collOptionCartItemOrderProducts as $o) {
                    $o->clearAllReferences($deep);
                }
            }
        } // if ($deep)

        $this->collOptionCartItemOrderProducts = null;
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
        return (string) $this->exportTo(OptionFileTableMap::DEFAULT_STRING_FORMAT);
    }

    // timestampable behavior

    /**
     * Mark the current object so that the update date doesn't get updated during next save
     *
     * @return $this The current object (for fluent API support)
     */
    public function keepUpdateDateUnchanged()
    {
        $this->modifiedColumns[OptionFileTableMap::COL_UPDATED_AT] = true;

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
            $event = new OptionFileEvent($this);

            $con->getEventDispatcher()
                ->dispatch(
                    $event,
                    OptionFileEvent::PRE_SAVE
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
                    new OptionFileEvent($this),
                    OptionFileEvent::POST_SAVE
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
            $event = new OptionFileEvent($this);
            $con->getEventDispatcher()
                ->dispatch(
                    $event,
                    OptionFileEvent::PRE_INSERT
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
                    new OptionFileEvent($this),
                    OptionFileEvent::POST_INSERT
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
            $event = new OptionFileEvent($this);

            $con->getEventDispatcher()
                ->dispatch(
                    $event,
                    OptionFileEvent::PRE_UPDATE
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
                    new OptionFileEvent($this),
                    OptionFileEvent::POST_UPDATE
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
            $event = new OptionFileEvent($this);

            $con->getEventDispatcher()
                ->dispatch(
                    $event,
                    OptionFileEvent::PRE_DELETE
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
                    new OptionFileEvent($this),
                    OptionFileEvent::POST_DELETE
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
