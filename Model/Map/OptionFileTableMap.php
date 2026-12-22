<?php

namespace Option\Model\Map;

use Option\Model\OptionFile;
use Option\Model\OptionFileQuery;
use Propel\Runtime\Propel;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\ActiveQuery\InstancePoolTrait;
use Propel\Runtime\Connection\ConnectionInterface;
use Propel\Runtime\DataFetcher\DataFetcherInterface;
use Propel\Runtime\Exception\PropelException;
use Propel\Runtime\Map\RelationMap;
use Propel\Runtime\Map\TableMap;
use Propel\Runtime\Map\TableMapTrait;


/**
 * This class defines the structure of the 'option_file' table.
 *
 *
 *
 * This map class is used by Propel to do runtime db structure discovery.
 * For example, the createSelectSql() method checks the type of a given column used in an
 * ORDER BY clause to know whether it needs to apply SQL to make the ORDER BY case-insensitive
 * (i.e. if it's a text column type).
 */
class OptionFileTableMap extends TableMap
{
    use InstancePoolTrait;
    use TableMapTrait;

    /**
     * The (dot-path) name of this class
     */
    public const CLASS_NAME = 'Option.Model.Map.OptionFileTableMap';

    /**
     * The default database name for this class
     */
    public const DATABASE_NAME = 'TheliaMain';

    /**
     * The table name for this class
     */
    public const TABLE_NAME = 'option_file';

    /**
     * The PHP name of this class (PascalCase)
     */
    public const TABLE_PHP_NAME = 'OptionFile';

    /**
     * The related Propel class for this table
     */
    public const OM_CLASS = '\\Option\\Model\\OptionFile';

    /**
     * A class that can be returned by this tableMap
     */
    public const CLASS_DEFAULT = 'Option.Model.OptionFile';

    /**
     * The total number of columns
     */
    public const NUM_COLUMNS = 10;

    /**
     * The number of lazy-loaded columns
     */
    public const NUM_LAZY_LOAD_COLUMNS = 0;

    /**
     * The number of columns to hydrate (NUM_COLUMNS - NUM_LAZY_LOAD_COLUMNS)
     */
    public const NUM_HYDRATE_COLUMNS = 10;

    /**
     * the column name for the id field
     */
    public const COL_ID = 'option_file.id';

    /**
     * the column name for the token field
     */
    public const COL_TOKEN = 'option_file.token';

    /**
     * the column name for the option_id field
     */
    public const COL_OPTION_ID = 'option_file.option_id';

    /**
     * the column name for the original_name field
     */
    public const COL_ORIGINAL_NAME = 'option_file.original_name';

    /**
     * the column name for the stored_name field
     */
    public const COL_STORED_NAME = 'option_file.stored_name';

    /**
     * the column name for the mime_type field
     */
    public const COL_MIME_TYPE = 'option_file.mime_type';

    /**
     * the column name for the size field
     */
    public const COL_SIZE = 'option_file.size';

    /**
     * the column name for the sender field
     */
    public const COL_SENDER = 'option_file.sender';

    /**
     * the column name for the created_at field
     */
    public const COL_CREATED_AT = 'option_file.created_at';

    /**
     * the column name for the updated_at field
     */
    public const COL_UPDATED_AT = 'option_file.updated_at';

    /**
     * The default string format for model objects of the related table
     */
    public const DEFAULT_STRING_FORMAT = 'YAML';

    /**
     * holds an array of fieldnames
     *
     * first dimension keys are the type constants
     * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
     *
     * @var array<string, mixed>
     */
    protected static $fieldNames = [
        self::TYPE_PHPNAME       => ['Id', 'Token', 'OptionId', 'OriginalName', 'StoredName', 'MimeType', 'Size', 'Sender', 'CreatedAt', 'UpdatedAt', ],
        self::TYPE_CAMELNAME     => ['id', 'token', 'optionId', 'originalName', 'storedName', 'mimeType', 'size', 'sender', 'createdAt', 'updatedAt', ],
        self::TYPE_COLNAME       => [OptionFileTableMap::COL_ID, OptionFileTableMap::COL_TOKEN, OptionFileTableMap::COL_OPTION_ID, OptionFileTableMap::COL_ORIGINAL_NAME, OptionFileTableMap::COL_STORED_NAME, OptionFileTableMap::COL_MIME_TYPE, OptionFileTableMap::COL_SIZE, OptionFileTableMap::COL_SENDER, OptionFileTableMap::COL_CREATED_AT, OptionFileTableMap::COL_UPDATED_AT, ],
        self::TYPE_FIELDNAME     => ['id', 'token', 'option_id', 'original_name', 'stored_name', 'mime_type', 'size', 'sender', 'created_at', 'updated_at', ],
        self::TYPE_NUM           => [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, ]
    ];

    /**
     * holds an array of keys for quick access to the fieldnames array
     *
     * first dimension keys are the type constants
     * e.g. self::$fieldKeys[self::TYPE_PHPNAME]['Id'] = 0
     *
     * @var array<string, mixed>
     */
    protected static $fieldKeys = [
        self::TYPE_PHPNAME       => ['Id' => 0, 'Token' => 1, 'OptionId' => 2, 'OriginalName' => 3, 'StoredName' => 4, 'MimeType' => 5, 'Size' => 6, 'Sender' => 7, 'CreatedAt' => 8, 'UpdatedAt' => 9, ],
        self::TYPE_CAMELNAME     => ['id' => 0, 'token' => 1, 'optionId' => 2, 'originalName' => 3, 'storedName' => 4, 'mimeType' => 5, 'size' => 6, 'sender' => 7, 'createdAt' => 8, 'updatedAt' => 9, ],
        self::TYPE_COLNAME       => [OptionFileTableMap::COL_ID => 0, OptionFileTableMap::COL_TOKEN => 1, OptionFileTableMap::COL_OPTION_ID => 2, OptionFileTableMap::COL_ORIGINAL_NAME => 3, OptionFileTableMap::COL_STORED_NAME => 4, OptionFileTableMap::COL_MIME_TYPE => 5, OptionFileTableMap::COL_SIZE => 6, OptionFileTableMap::COL_SENDER => 7, OptionFileTableMap::COL_CREATED_AT => 8, OptionFileTableMap::COL_UPDATED_AT => 9, ],
        self::TYPE_FIELDNAME     => ['id' => 0, 'token' => 1, 'option_id' => 2, 'original_name' => 3, 'stored_name' => 4, 'mime_type' => 5, 'size' => 6, 'sender' => 7, 'created_at' => 8, 'updated_at' => 9, ],
        self::TYPE_NUM           => [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, ]
    ];

    /**
     * Holds a list of column names and their normalized version.
     *
     * @var array<string>
     */
    protected $normalizedColumnNameMap = [
        'Id' => 'ID',
        'OptionFile.Id' => 'ID',
        'id' => 'ID',
        'optionFile.id' => 'ID',
        'OptionFileTableMap::COL_ID' => 'ID',
        'COL_ID' => 'ID',
        'option_file.id' => 'ID',
        'Token' => 'TOKEN',
        'OptionFile.Token' => 'TOKEN',
        'token' => 'TOKEN',
        'optionFile.token' => 'TOKEN',
        'OptionFileTableMap::COL_TOKEN' => 'TOKEN',
        'COL_TOKEN' => 'TOKEN',
        'option_file.token' => 'TOKEN',
        'OptionId' => 'OPTION_ID',
        'OptionFile.OptionId' => 'OPTION_ID',
        'optionId' => 'OPTION_ID',
        'optionFile.optionId' => 'OPTION_ID',
        'OptionFileTableMap::COL_OPTION_ID' => 'OPTION_ID',
        'COL_OPTION_ID' => 'OPTION_ID',
        'option_id' => 'OPTION_ID',
        'option_file.option_id' => 'OPTION_ID',
        'OriginalName' => 'ORIGINAL_NAME',
        'OptionFile.OriginalName' => 'ORIGINAL_NAME',
        'originalName' => 'ORIGINAL_NAME',
        'optionFile.originalName' => 'ORIGINAL_NAME',
        'OptionFileTableMap::COL_ORIGINAL_NAME' => 'ORIGINAL_NAME',
        'COL_ORIGINAL_NAME' => 'ORIGINAL_NAME',
        'original_name' => 'ORIGINAL_NAME',
        'option_file.original_name' => 'ORIGINAL_NAME',
        'StoredName' => 'STORED_NAME',
        'OptionFile.StoredName' => 'STORED_NAME',
        'storedName' => 'STORED_NAME',
        'optionFile.storedName' => 'STORED_NAME',
        'OptionFileTableMap::COL_STORED_NAME' => 'STORED_NAME',
        'COL_STORED_NAME' => 'STORED_NAME',
        'stored_name' => 'STORED_NAME',
        'option_file.stored_name' => 'STORED_NAME',
        'MimeType' => 'MIME_TYPE',
        'OptionFile.MimeType' => 'MIME_TYPE',
        'mimeType' => 'MIME_TYPE',
        'optionFile.mimeType' => 'MIME_TYPE',
        'OptionFileTableMap::COL_MIME_TYPE' => 'MIME_TYPE',
        'COL_MIME_TYPE' => 'MIME_TYPE',
        'mime_type' => 'MIME_TYPE',
        'option_file.mime_type' => 'MIME_TYPE',
        'Size' => 'SIZE',
        'OptionFile.Size' => 'SIZE',
        'size' => 'SIZE',
        'optionFile.size' => 'SIZE',
        'OptionFileTableMap::COL_SIZE' => 'SIZE',
        'COL_SIZE' => 'SIZE',
        'option_file.size' => 'SIZE',
        'Sender' => 'SENDER',
        'OptionFile.Sender' => 'SENDER',
        'sender' => 'SENDER',
        'optionFile.sender' => 'SENDER',
        'OptionFileTableMap::COL_SENDER' => 'SENDER',
        'COL_SENDER' => 'SENDER',
        'option_file.sender' => 'SENDER',
        'CreatedAt' => 'CREATED_AT',
        'OptionFile.CreatedAt' => 'CREATED_AT',
        'createdAt' => 'CREATED_AT',
        'optionFile.createdAt' => 'CREATED_AT',
        'OptionFileTableMap::COL_CREATED_AT' => 'CREATED_AT',
        'COL_CREATED_AT' => 'CREATED_AT',
        'created_at' => 'CREATED_AT',
        'option_file.created_at' => 'CREATED_AT',
        'UpdatedAt' => 'UPDATED_AT',
        'OptionFile.UpdatedAt' => 'UPDATED_AT',
        'updatedAt' => 'UPDATED_AT',
        'optionFile.updatedAt' => 'UPDATED_AT',
        'OptionFileTableMap::COL_UPDATED_AT' => 'UPDATED_AT',
        'COL_UPDATED_AT' => 'UPDATED_AT',
        'updated_at' => 'UPDATED_AT',
        'option_file.updated_at' => 'UPDATED_AT',
    ];

    /**
     * Initialize the table attributes and columns
     * Relations are not initialized by this method since they are lazy loaded
     *
     * @return void
     * @throws \Propel\Runtime\Exception\PropelException
     */
    public function initialize(): void
    {
        // attributes
        $this->setName('option_file');
        $this->setPhpName('OptionFile');
        $this->setIdentifierQuoting(true);
        $this->setClassName('\\Option\\Model\\OptionFile');
        $this->setPackage('Option.Model');
        $this->setUseIdGenerator(true);
        // columns
        $this->addPrimaryKey('id', 'Id', 'INTEGER', true, null, null);
        $this->addColumn('token', 'Token', 'CHAR', true, 64, null);
        $this->addForeignKey('option_id', 'OptionId', 'INTEGER', 'option_product', 'id', false, null, null);
        $this->addColumn('original_name', 'OriginalName', 'VARCHAR', true, 255, null);
        $this->addColumn('stored_name', 'StoredName', 'VARCHAR', true, 64, null);
        $this->addColumn('mime_type', 'MimeType', 'VARCHAR', true, 127, null);
        $this->addColumn('size', 'Size', 'INTEGER', true, null, 0);
        $this->addColumn('sender', 'Sender', 'CHAR', false, 64, null);
        $this->addColumn('created_at', 'CreatedAt', 'TIMESTAMP', false, null, null);
        $this->addColumn('updated_at', 'UpdatedAt', 'TIMESTAMP', false, null, null);
    }

    /**
     * Build the RelationMap objects for this table relationships
     *
     * @return void
     */
    public function buildRelations(): void
    {
        $this->addRelation('OptionProduct', '\\Option\\Model\\OptionProduct', RelationMap::MANY_TO_ONE, array (
  0 =>
  array (
    0 => ':option_id',
    1 => ':id',
  ),
), 'SET NULL', 'RESTRICT', null, false);
        $this->addRelation('OptionCartItemOrderProduct', '\\Option\\Model\\OptionCartItemOrderProduct', RelationMap::ONE_TO_MANY, array (
  0 =>
  array (
    0 => ':option_file_id',
    1 => ':id',
  ),
), 'SET NULL', null, 'OptionCartItemOrderProducts', false);
    }

    /**
     *
     * Gets the list of behaviors registered for this table
     *
     * @return array<string, array> Associative array (name => parameters) of behaviors
     */
    public function getBehaviors(): array
    {
        return [
            'timestampable' => ['create_column' => 'created_at', 'update_column' => 'updated_at', 'disable_created_at' => 'false', 'disable_updated_at' => 'false'],
        ];
    }

    /**
     * Method to invalidate the instance pool of all tables related to option_file     * by a foreign key with ON DELETE CASCADE
     */
    public static function clearRelatedInstancePool(): void
    {
        // Invalidate objects in related instance pools,
        // since one or more of them may be deleted by ON DELETE CASCADE/SETNULL rule.
        OptionCartItemOrderProductTableMap::clearInstancePool();
    }

    /**
     * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
     *
     * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
     * a multi-column primary key, a serialize()d version of the primary key will be returned.
     *
     * @param array $row Resultset row.
     * @param int $offset The 0-based offset for reading from the resultset row.
     * @param string $indexType One of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME
     *                           TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM
     *
     * @return string|null The primary key hash of the row
     */
    public static function getPrimaryKeyHashFromRow(array $row, int $offset = 0, string $indexType = TableMap::TYPE_NUM): ?string
    {
        // If the PK cannot be derived from the row, return NULL.
        if ($row[TableMap::TYPE_NUM == $indexType ? 0 + $offset : static::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)] === null) {
            return null;
        }

        return null === $row[TableMap::TYPE_NUM == $indexType ? 0 + $offset : static::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)] || is_scalar($row[TableMap::TYPE_NUM == $indexType ? 0 + $offset : static::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)]) || is_callable([$row[TableMap::TYPE_NUM == $indexType ? 0 + $offset : static::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)], '__toString']) ? (string) $row[TableMap::TYPE_NUM == $indexType ? 0 + $offset : static::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)] : $row[TableMap::TYPE_NUM == $indexType ? 0 + $offset : static::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)];
    }

    /**
     * Retrieves the primary key from the DB resultset row
     * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
     * a multi-column primary key, an array of the primary key columns will be returned.
     *
     * @param array $row Resultset row.
     * @param int $offset The 0-based offset for reading from the resultset row.
     * @param string $indexType One of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME
     *                           TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM
     *
     * @return mixed The primary key of the row
     */
    public static function getPrimaryKeyFromRow(array $row, int $offset = 0, string $indexType = TableMap::TYPE_NUM)
    {
        return (int) $row[
            $indexType == TableMap::TYPE_NUM
                ? 0 + $offset
                : self::translateFieldName('Id', TableMap::TYPE_PHPNAME, $indexType)
        ];
    }

    /**
     * The class that the tableMap will make instances of.
     *
     * If $withPrefix is true, the returned path
     * uses a dot-path notation which is translated into a path
     * relative to a location on the PHP include_path.
     * (e.g. path.to.MyClass -> 'path/to/MyClass.php')
     *
     * @param bool $withPrefix Whether to return the path with the class name
     * @return string path.to.ClassName
     */
    public static function getOMClass(bool $withPrefix = true): string
    {
        return $withPrefix ? OptionFileTableMap::CLASS_DEFAULT : OptionFileTableMap::OM_CLASS;
    }

    /**
     * Populates an object of the default type or an object that inherit from the default.
     *
     * @param array $row Row returned by DataFetcher->fetch().
     * @param int $offset The 0-based offset for reading from the resultset row.
     * @param string $indexType The index type of $row. Mostly DataFetcher->getIndexType().
                                 One of the class type constants TableMap::TYPE_PHPNAME, TableMap::TYPE_CAMELNAME
     *                           TableMap::TYPE_COLNAME, TableMap::TYPE_FIELDNAME, TableMap::TYPE_NUM.
     *
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     * @return array (OptionFile object, last column rank)
     */
    public static function populateObject(array $row, int $offset = 0, string $indexType = TableMap::TYPE_NUM): array
    {
        $key = OptionFileTableMap::getPrimaryKeyHashFromRow($row, $offset, $indexType);
        if (null !== ($obj = OptionFileTableMap::getInstanceFromPool($key))) {
            // We no longer rehydrate the object, since this can cause data loss.
            // See http://www.propelorm.org/ticket/509
            // $obj->hydrate($row, $offset, true); // rehydrate
            $col = $offset + OptionFileTableMap::NUM_HYDRATE_COLUMNS;
        } else {
            $cls = OptionFileTableMap::OM_CLASS;
            /** @var OptionFile $obj */
            $obj = new $cls();
            $col = $obj->hydrate($row, $offset, false, $indexType);
            OptionFileTableMap::addInstanceToPool($obj, $key);
        }

        return [$obj, $col];
    }

    /**
     * The returned array will contain objects of the default type or
     * objects that inherit from the default.
     *
     * @param DataFetcherInterface $dataFetcher
     * @return array<object>
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     */
    public static function populateObjects(DataFetcherInterface $dataFetcher): array
    {
        $results = [];

        // set the class once to avoid overhead in the loop
        $cls = static::getOMClass(false);
        // populate the object(s)
        while ($row = $dataFetcher->fetch()) {
            $key = OptionFileTableMap::getPrimaryKeyHashFromRow($row, 0, $dataFetcher->getIndexType());
            if (null !== ($obj = OptionFileTableMap::getInstanceFromPool($key))) {
                // We no longer rehydrate the object, since this can cause data loss.
                // See http://www.propelorm.org/ticket/509
                // $obj->hydrate($row, 0, true); // rehydrate
                $results[] = $obj;
            } else {
                /** @var OptionFile $obj */
                $obj = new $cls();
                $obj->hydrate($row);
                $results[] = $obj;
                OptionFileTableMap::addInstanceToPool($obj, $key);
            } // if key exists
        }

        return $results;
    }
    /**
     * Add all the columns needed to create a new object.
     *
     * Note: any columns that were marked with lazyLoad="true" in the
     * XML schema will not be added to the select list and only loaded
     * on demand.
     *
     * @param Criteria $criteria Object containing the columns to add.
     * @param string|null $alias Optional table alias
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     * @return void
     */
    public static function addSelectColumns(Criteria $criteria, ?string $alias = null): void
    {
        if (null === $alias) {
            $criteria->addSelectColumn(OptionFileTableMap::COL_ID);
            $criteria->addSelectColumn(OptionFileTableMap::COL_TOKEN);
            $criteria->addSelectColumn(OptionFileTableMap::COL_OPTION_ID);
            $criteria->addSelectColumn(OptionFileTableMap::COL_ORIGINAL_NAME);
            $criteria->addSelectColumn(OptionFileTableMap::COL_STORED_NAME);
            $criteria->addSelectColumn(OptionFileTableMap::COL_MIME_TYPE);
            $criteria->addSelectColumn(OptionFileTableMap::COL_SIZE);
            $criteria->addSelectColumn(OptionFileTableMap::COL_SENDER);
            $criteria->addSelectColumn(OptionFileTableMap::COL_CREATED_AT);
            $criteria->addSelectColumn(OptionFileTableMap::COL_UPDATED_AT);
        } else {
            $criteria->addSelectColumn($alias . '.id');
            $criteria->addSelectColumn($alias . '.token');
            $criteria->addSelectColumn($alias . '.option_id');
            $criteria->addSelectColumn($alias . '.original_name');
            $criteria->addSelectColumn($alias . '.stored_name');
            $criteria->addSelectColumn($alias . '.mime_type');
            $criteria->addSelectColumn($alias . '.size');
            $criteria->addSelectColumn($alias . '.sender');
            $criteria->addSelectColumn($alias . '.created_at');
            $criteria->addSelectColumn($alias . '.updated_at');
        }
    }

    /**
     * Remove all the columns needed to create a new object.
     *
     * Note: any columns that were marked with lazyLoad="true" in the
     * XML schema will not be removed as they are only loaded on demand.
     *
     * @param Criteria $criteria Object containing the columns to remove.
     * @param string|null $alias Optional table alias
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     * @return void
     */
    public static function removeSelectColumns(Criteria $criteria, ?string $alias = null): void
    {
        if (null === $alias) {
            $criteria->removeSelectColumn(OptionFileTableMap::COL_ID);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_TOKEN);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_OPTION_ID);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_ORIGINAL_NAME);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_STORED_NAME);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_MIME_TYPE);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_SIZE);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_SENDER);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_CREATED_AT);
            $criteria->removeSelectColumn(OptionFileTableMap::COL_UPDATED_AT);
        } else {
            $criteria->removeSelectColumn($alias . '.id');
            $criteria->removeSelectColumn($alias . '.token');
            $criteria->removeSelectColumn($alias . '.option_id');
            $criteria->removeSelectColumn($alias . '.original_name');
            $criteria->removeSelectColumn($alias . '.stored_name');
            $criteria->removeSelectColumn($alias . '.mime_type');
            $criteria->removeSelectColumn($alias . '.size');
            $criteria->removeSelectColumn($alias . '.sender');
            $criteria->removeSelectColumn($alias . '.created_at');
            $criteria->removeSelectColumn($alias . '.updated_at');
        }
    }

    /**
     * Returns the TableMap related to this object.
     * This method is not needed for general use but a specific application could have a need.
     * @return TableMap
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     */
    public static function getTableMap(): TableMap
    {
        return Propel::getServiceContainer()->getDatabaseMap(OptionFileTableMap::DATABASE_NAME)->getTable(OptionFileTableMap::TABLE_NAME);
    }

    /**
     * Performs a DELETE on the database, given a OptionFile or Criteria object OR a primary key value.
     *
     * @param mixed $values Criteria or OptionFile object or primary key or array of primary keys
     *              which is used to create the DELETE statement
     * @param ConnectionInterface $con the connection to use
     * @return int The number of affected rows (if supported by underlying database driver).  This includes CASCADE-related rows
     *                         if supported by native driver or if emulated using Propel.
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     */
     public static function doDelete($values, ?ConnectionInterface $con = null): int
     {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionFileTableMap::DATABASE_NAME);
        }

        if ($values instanceof Criteria) {
            // rename for clarity
            $criteria = $values;
        } elseif ($values instanceof \Option\Model\OptionFile) { // it's a model object
            // create criteria based on pk values
            $criteria = $values->buildPkeyCriteria();
        } else { // it's a primary key, or an array of pks
            $criteria = new Criteria(OptionFileTableMap::DATABASE_NAME);
            $criteria->add(OptionFileTableMap::COL_ID, (array) $values, Criteria::IN);
        }

        $query = OptionFileQuery::create()->mergeWith($criteria);

        if ($values instanceof Criteria) {
            OptionFileTableMap::clearInstancePool();
        } elseif (!\is_object($values)) { // it's a primary key, or an array of pks
            foreach ((array) $values as $singleval) {
                OptionFileTableMap::removeInstanceFromPool($singleval);
            }
        }

        return $query->delete($con);
    }

    /**
     * Deletes all rows from the option_file table.
     *
     * @param ConnectionInterface $con the connection to use
     * @return int The number of affected rows (if supported by underlying database driver).
     */
    public static function doDeleteAll(?ConnectionInterface $con = null): int
    {
        return OptionFileQuery::create()->doDeleteAll($con);
    }

    /**
     * Performs an INSERT on the database, given a OptionFile or Criteria object.
     *
     * @param mixed $criteria Criteria or OptionFile object containing data that is used to create the INSERT statement.
     * @param ConnectionInterface $con the ConnectionInterface connection to use
     * @return mixed The new primary key.
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     */
    public static function doInsert($criteria, ?ConnectionInterface $con = null)
    {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionFileTableMap::DATABASE_NAME);
        }

        if ($criteria instanceof Criteria) {
            $criteria = clone $criteria; // rename for clarity
        } else {
            $criteria = $criteria->buildCriteria(); // build Criteria from OptionFile object
        }

        if ($criteria->containsKey(OptionFileTableMap::COL_ID) && $criteria->keyContainsValue(OptionFileTableMap::COL_ID) ) {
            throw new PropelException('Cannot insert a value for auto-increment primary key ('.OptionFileTableMap::COL_ID.')');
        }


        // Set the correct dbName
        $query = OptionFileQuery::create()->mergeWith($criteria);

        // use transaction because $criteria could contain info
        // for more than one table (I guess, conceivably)
        return $con->transaction(function () use ($con, $query) {
            return $query->doInsert($con);
        });
    }

}
