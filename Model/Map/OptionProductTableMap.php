<?php

namespace Option\Model\Map;

use Option\Model\OptionProduct;
use Option\Model\OptionProductQuery;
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
 * This class defines the structure of the 'option_product' table.
 *
 *
 *
 * This map class is used by Propel to do runtime db structure discovery.
 * For example, the createSelectSql() method checks the type of a given column used in an
 * ORDER BY clause to know whether it needs to apply SQL to make the ORDER BY case-insensitive
 * (i.e. if it's a text column type).
 */
class OptionProductTableMap extends TableMap
{
    use InstancePoolTrait;
    use TableMapTrait;

    /**
     * The (dot-path) name of this class
     */
    public const CLASS_NAME = 'Option.Model.Map.OptionProductTableMap';

    /**
     * The default database name for this class
     */
    public const DATABASE_NAME = 'TheliaMain';

    /**
     * The table name for this class
     */
    public const TABLE_NAME = 'option_product';

    /**
     * The PHP name of this class (PascalCase)
     */
    public const TABLE_PHP_NAME = 'OptionProduct';

    /**
     * The related Propel class for this table
     */
    public const OM_CLASS = '\\Option\\Model\\OptionProduct';

    /**
     * A class that can be returned by this tableMap
     */
    public const CLASS_DEFAULT = 'Option.Model.OptionProduct';

    /**
     * The total number of columns
     */
    public const NUM_COLUMNS = 7;

    /**
     * The number of lazy-loaded columns
     */
    public const NUM_LAZY_LOAD_COLUMNS = 0;

    /**
     * The number of columns to hydrate (NUM_COLUMNS - NUM_LAZY_LOAD_COLUMNS)
     */
    public const NUM_HYDRATE_COLUMNS = 7;

    /**
     * the column name for the id field
     */
    public const COL_ID = 'option_product.id';

    /**
     * the column name for the product_id field
     */
    public const COL_PRODUCT_ID = 'option_product.product_id';

    /**
     * the column name for the is_customizable field
     */
    public const COL_IS_CUSTOMIZABLE = 'option_product.is_customizable';

    /**
     * the column name for the input_type field
     */
    public const COL_INPUT_TYPE = 'option_product.input_type';

    /**
     * the column name for the is_required field
     */
    public const COL_IS_REQUIRED = 'option_product.is_required';

    /**
     * the column name for the price_type field
     */
    public const COL_PRICE_TYPE = 'option_product.price_type';

    /**
     * the column name for the percentage field
     */
    public const COL_PERCENTAGE = 'option_product.percentage';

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
        self::TYPE_PHPNAME       => ['Id', 'ProductId', 'IsCustomizable', 'InputType', 'IsRequired', 'PriceType', 'Percentage', ],
        self::TYPE_CAMELNAME     => ['id', 'productId', 'isCustomizable', 'inputType', 'isRequired', 'priceType', 'percentage', ],
        self::TYPE_COLNAME       => [OptionProductTableMap::COL_ID, OptionProductTableMap::COL_PRODUCT_ID, OptionProductTableMap::COL_IS_CUSTOMIZABLE, OptionProductTableMap::COL_INPUT_TYPE, OptionProductTableMap::COL_IS_REQUIRED, OptionProductTableMap::COL_PRICE_TYPE, OptionProductTableMap::COL_PERCENTAGE, ],
        self::TYPE_FIELDNAME     => ['id', 'product_id', 'is_customizable', 'input_type', 'is_required', 'price_type', 'percentage', ],
        self::TYPE_NUM           => [0, 1, 2, 3, 4, 5, 6, ]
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
        self::TYPE_PHPNAME       => ['Id' => 0, 'ProductId' => 1, 'IsCustomizable' => 2, 'InputType' => 3, 'IsRequired' => 4, 'PriceType' => 5, 'Percentage' => 6, ],
        self::TYPE_CAMELNAME     => ['id' => 0, 'productId' => 1, 'isCustomizable' => 2, 'inputType' => 3, 'isRequired' => 4, 'priceType' => 5, 'percentage' => 6, ],
        self::TYPE_COLNAME       => [OptionProductTableMap::COL_ID => 0, OptionProductTableMap::COL_PRODUCT_ID => 1, OptionProductTableMap::COL_IS_CUSTOMIZABLE => 2, OptionProductTableMap::COL_INPUT_TYPE => 3, OptionProductTableMap::COL_IS_REQUIRED => 4, OptionProductTableMap::COL_PRICE_TYPE => 5, OptionProductTableMap::COL_PERCENTAGE => 6, ],
        self::TYPE_FIELDNAME     => ['id' => 0, 'product_id' => 1, 'is_customizable' => 2, 'input_type' => 3, 'is_required' => 4, 'price_type' => 5, 'percentage' => 6, ],
        self::TYPE_NUM           => [0, 1, 2, 3, 4, 5, 6, ]
    ];

    /**
     * Holds a list of column names and their normalized version.
     *
     * @var array<string>
     */
    protected $normalizedColumnNameMap = [
        'Id' => 'ID',
        'OptionProduct.Id' => 'ID',
        'id' => 'ID',
        'optionProduct.id' => 'ID',
        'OptionProductTableMap::COL_ID' => 'ID',
        'COL_ID' => 'ID',
        'option_product.id' => 'ID',
        'ProductId' => 'PRODUCT_ID',
        'OptionProduct.ProductId' => 'PRODUCT_ID',
        'productId' => 'PRODUCT_ID',
        'optionProduct.productId' => 'PRODUCT_ID',
        'OptionProductTableMap::COL_PRODUCT_ID' => 'PRODUCT_ID',
        'COL_PRODUCT_ID' => 'PRODUCT_ID',
        'product_id' => 'PRODUCT_ID',
        'option_product.product_id' => 'PRODUCT_ID',
        'IsCustomizable' => 'IS_CUSTOMIZABLE',
        'OptionProduct.IsCustomizable' => 'IS_CUSTOMIZABLE',
        'isCustomizable' => 'IS_CUSTOMIZABLE',
        'optionProduct.isCustomizable' => 'IS_CUSTOMIZABLE',
        'OptionProductTableMap::COL_IS_CUSTOMIZABLE' => 'IS_CUSTOMIZABLE',
        'COL_IS_CUSTOMIZABLE' => 'IS_CUSTOMIZABLE',
        'is_customizable' => 'IS_CUSTOMIZABLE',
        'option_product.is_customizable' => 'IS_CUSTOMIZABLE',
        'InputType' => 'INPUT_TYPE',
        'OptionProduct.InputType' => 'INPUT_TYPE',
        'inputType' => 'INPUT_TYPE',
        'optionProduct.inputType' => 'INPUT_TYPE',
        'OptionProductTableMap::COL_INPUT_TYPE' => 'INPUT_TYPE',
        'COL_INPUT_TYPE' => 'INPUT_TYPE',
        'input_type' => 'INPUT_TYPE',
        'option_product.input_type' => 'INPUT_TYPE',
        'IsRequired' => 'IS_REQUIRED',
        'OptionProduct.IsRequired' => 'IS_REQUIRED',
        'isRequired' => 'IS_REQUIRED',
        'optionProduct.isRequired' => 'IS_REQUIRED',
        'OptionProductTableMap::COL_IS_REQUIRED' => 'IS_REQUIRED',
        'COL_IS_REQUIRED' => 'IS_REQUIRED',
        'is_required' => 'IS_REQUIRED',
        'option_product.is_required' => 'IS_REQUIRED',
        'PriceType' => 'PRICE_TYPE',
        'OptionProduct.PriceType' => 'PRICE_TYPE',
        'priceType' => 'PRICE_TYPE',
        'optionProduct.priceType' => 'PRICE_TYPE',
        'OptionProductTableMap::COL_PRICE_TYPE' => 'PRICE_TYPE',
        'COL_PRICE_TYPE' => 'PRICE_TYPE',
        'price_type' => 'PRICE_TYPE',
        'option_product.price_type' => 'PRICE_TYPE',
        'Percentage' => 'PERCENTAGE',
        'OptionProduct.Percentage' => 'PERCENTAGE',
        'percentage' => 'PERCENTAGE',
        'optionProduct.percentage' => 'PERCENTAGE',
        'OptionProductTableMap::COL_PERCENTAGE' => 'PERCENTAGE',
        'COL_PERCENTAGE' => 'PERCENTAGE',
        'option_product.percentage' => 'PERCENTAGE',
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
        $this->setName('option_product');
        $this->setPhpName('OptionProduct');
        $this->setIdentifierQuoting(true);
        $this->setClassName('\\Option\\Model\\OptionProduct');
        $this->setPackage('Option.Model');
        $this->setUseIdGenerator(true);
        // columns
        $this->addPrimaryKey('id', 'Id', 'INTEGER', true, null, null);
        $this->addForeignKey('product_id', 'ProductId', 'INTEGER', 'product', 'id', true, null, null);
        $this->addColumn('is_customizable', 'IsCustomizable', 'BOOLEAN', true, 1, false);
        $this->addColumn('input_type', 'InputType', 'VARCHAR', false, 20, null);
        $this->addColumn('is_required', 'IsRequired', 'BOOLEAN', true, 1, false);
        $this->addColumn('price_type', 'PriceType', 'VARCHAR', true, 10, 'fixed');
        $this->addColumn('percentage', 'Percentage', 'DECIMAL', true, 16, 0.000000);
    }

    /**
     * Build the RelationMap objects for this table relationships
     *
     * @return void
     */
    public function buildRelations(): void
    {
        $this->addRelation('Product', '\\Thelia\\Model\\Product', RelationMap::MANY_TO_ONE, array (
  0 =>
  array (
    0 => ':product_id',
    1 => ':id',
  ),
), 'CASCADE', 'RESTRICT', null, false);
        $this->addRelation('OptionChoice', '\\Option\\Model\\OptionChoice', RelationMap::ONE_TO_MANY, array (
  0 =>
  array (
    0 => ':option_id',
    1 => ':id',
  ),
), 'CASCADE', 'RESTRICT', 'OptionChoices', false);
        $this->addRelation('OptionFile', '\\Option\\Model\\OptionFile', RelationMap::ONE_TO_MANY, array (
  0 =>
  array (
    0 => ':option_id',
    1 => ':id',
  ),
), 'SET NULL', 'RESTRICT', 'OptionFiles', false);
        $this->addRelation('ProductAvailableOption', '\\Option\\Model\\ProductAvailableOption', RelationMap::ONE_TO_MANY, array (
  0 =>
  array (
    0 => ':option_id',
    1 => ':id',
  ),
), 'CASCADE', 'RESTRICT', 'ProductAvailableOptions', false);
        $this->addRelation('CategoryAvailableOption', '\\Option\\Model\\CategoryAvailableOption', RelationMap::ONE_TO_MANY, array (
  0 =>
  array (
    0 => ':option_id',
    1 => ':id',
  ),
), 'CASCADE', 'RESTRICT', 'CategoryAvailableOptions', false);
        $this->addRelation('TemplateAvailableOption', '\\Option\\Model\\TemplateAvailableOption', RelationMap::ONE_TO_MANY, array (
  0 =>
  array (
    0 => ':option_id',
    1 => ':id',
  ),
), 'CASCADE', 'RESTRICT', 'TemplateAvailableOptions', false);
    }

    /**
     * Method to invalidate the instance pool of all tables related to option_product     * by a foreign key with ON DELETE CASCADE
     */
    public static function clearRelatedInstancePool(): void
    {
        // Invalidate objects in related instance pools,
        // since one or more of them may be deleted by ON DELETE CASCADE/SETNULL rule.
        OptionChoiceTableMap::clearInstancePool();
        OptionFileTableMap::clearInstancePool();
        ProductAvailableOptionTableMap::clearInstancePool();
        CategoryAvailableOptionTableMap::clearInstancePool();
        TemplateAvailableOptionTableMap::clearInstancePool();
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
        return $withPrefix ? OptionProductTableMap::CLASS_DEFAULT : OptionProductTableMap::OM_CLASS;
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
     * @return array (OptionProduct object, last column rank)
     */
    public static function populateObject(array $row, int $offset = 0, string $indexType = TableMap::TYPE_NUM): array
    {
        $key = OptionProductTableMap::getPrimaryKeyHashFromRow($row, $offset, $indexType);
        if (null !== ($obj = OptionProductTableMap::getInstanceFromPool($key))) {
            // We no longer rehydrate the object, since this can cause data loss.
            // See http://www.propelorm.org/ticket/509
            // $obj->hydrate($row, $offset, true); // rehydrate
            $col = $offset + OptionProductTableMap::NUM_HYDRATE_COLUMNS;
        } else {
            $cls = OptionProductTableMap::OM_CLASS;
            /** @var OptionProduct $obj */
            $obj = new $cls();
            $col = $obj->hydrate($row, $offset, false, $indexType);
            OptionProductTableMap::addInstanceToPool($obj, $key);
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
            $key = OptionProductTableMap::getPrimaryKeyHashFromRow($row, 0, $dataFetcher->getIndexType());
            if (null !== ($obj = OptionProductTableMap::getInstanceFromPool($key))) {
                // We no longer rehydrate the object, since this can cause data loss.
                // See http://www.propelorm.org/ticket/509
                // $obj->hydrate($row, 0, true); // rehydrate
                $results[] = $obj;
            } else {
                /** @var OptionProduct $obj */
                $obj = new $cls();
                $obj->hydrate($row);
                $results[] = $obj;
                OptionProductTableMap::addInstanceToPool($obj, $key);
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
            $criteria->addSelectColumn(OptionProductTableMap::COL_ID);
            $criteria->addSelectColumn(OptionProductTableMap::COL_PRODUCT_ID);
            $criteria->addSelectColumn(OptionProductTableMap::COL_IS_CUSTOMIZABLE);
            $criteria->addSelectColumn(OptionProductTableMap::COL_INPUT_TYPE);
            $criteria->addSelectColumn(OptionProductTableMap::COL_IS_REQUIRED);
            $criteria->addSelectColumn(OptionProductTableMap::COL_PRICE_TYPE);
            $criteria->addSelectColumn(OptionProductTableMap::COL_PERCENTAGE);
        } else {
            $criteria->addSelectColumn($alias . '.id');
            $criteria->addSelectColumn($alias . '.product_id');
            $criteria->addSelectColumn($alias . '.is_customizable');
            $criteria->addSelectColumn($alias . '.input_type');
            $criteria->addSelectColumn($alias . '.is_required');
            $criteria->addSelectColumn($alias . '.price_type');
            $criteria->addSelectColumn($alias . '.percentage');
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
            $criteria->removeSelectColumn(OptionProductTableMap::COL_ID);
            $criteria->removeSelectColumn(OptionProductTableMap::COL_PRODUCT_ID);
            $criteria->removeSelectColumn(OptionProductTableMap::COL_IS_CUSTOMIZABLE);
            $criteria->removeSelectColumn(OptionProductTableMap::COL_INPUT_TYPE);
            $criteria->removeSelectColumn(OptionProductTableMap::COL_IS_REQUIRED);
            $criteria->removeSelectColumn(OptionProductTableMap::COL_PRICE_TYPE);
            $criteria->removeSelectColumn(OptionProductTableMap::COL_PERCENTAGE);
        } else {
            $criteria->removeSelectColumn($alias . '.id');
            $criteria->removeSelectColumn($alias . '.product_id');
            $criteria->removeSelectColumn($alias . '.is_customizable');
            $criteria->removeSelectColumn($alias . '.input_type');
            $criteria->removeSelectColumn($alias . '.is_required');
            $criteria->removeSelectColumn($alias . '.price_type');
            $criteria->removeSelectColumn($alias . '.percentage');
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
        return Propel::getServiceContainer()->getDatabaseMap(OptionProductTableMap::DATABASE_NAME)->getTable(OptionProductTableMap::TABLE_NAME);
    }

    /**
     * Performs a DELETE on the database, given a OptionProduct or Criteria object OR a primary key value.
     *
     * @param mixed $values Criteria or OptionProduct object or primary key or array of primary keys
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
            $con = Propel::getServiceContainer()->getWriteConnection(OptionProductTableMap::DATABASE_NAME);
        }

        if ($values instanceof Criteria) {
            // rename for clarity
            $criteria = $values;
        } elseif ($values instanceof \Option\Model\OptionProduct) { // it's a model object
            // create criteria based on pk values
            $criteria = $values->buildPkeyCriteria();
        } else { // it's a primary key, or an array of pks
            $criteria = new Criteria(OptionProductTableMap::DATABASE_NAME);
            $criteria->add(OptionProductTableMap::COL_ID, (array) $values, Criteria::IN);
        }

        $query = OptionProductQuery::create()->mergeWith($criteria);

        if ($values instanceof Criteria) {
            OptionProductTableMap::clearInstancePool();
        } elseif (!\is_object($values)) { // it's a primary key, or an array of pks
            foreach ((array) $values as $singleval) {
                OptionProductTableMap::removeInstanceFromPool($singleval);
            }
        }

        return $query->delete($con);
    }

    /**
     * Deletes all rows from the option_product table.
     *
     * @param ConnectionInterface $con the connection to use
     * @return int The number of affected rows (if supported by underlying database driver).
     */
    public static function doDeleteAll(?ConnectionInterface $con = null): int
    {
        return OptionProductQuery::create()->doDeleteAll($con);
    }

    /**
     * Performs an INSERT on the database, given a OptionProduct or Criteria object.
     *
     * @param mixed $criteria Criteria or OptionProduct object containing data that is used to create the INSERT statement.
     * @param ConnectionInterface $con the ConnectionInterface connection to use
     * @return mixed The new primary key.
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     */
    public static function doInsert($criteria, ?ConnectionInterface $con = null)
    {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionProductTableMap::DATABASE_NAME);
        }

        if ($criteria instanceof Criteria) {
            $criteria = clone $criteria; // rename for clarity
        } else {
            $criteria = $criteria->buildCriteria(); // build Criteria from OptionProduct object
        }

        if ($criteria->containsKey(OptionProductTableMap::COL_ID) && $criteria->keyContainsValue(OptionProductTableMap::COL_ID) ) {
            throw new PropelException('Cannot insert a value for auto-increment primary key ('.OptionProductTableMap::COL_ID.')');
        }


        // Set the correct dbName
        $query = OptionProductQuery::create()->mergeWith($criteria);

        // use transaction because $criteria could contain info
        // for more than one table (I guess, conceivably)
        return $con->transaction(function () use ($con, $query) {
            return $query->doInsert($con);
        });
    }

}
