<?php

namespace Option\Model\Base;

use \Exception;
use \PDO;
use Option\Model\OptionProduct as ChildOptionProduct;
use Option\Model\OptionProductQuery as ChildOptionProductQuery;
use Option\Model\Map\OptionProductTableMap;
use Propel\Runtime\Propel;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\ActiveQuery\ModelCriteria;
use Propel\Runtime\ActiveQuery\ModelJoin;
use Propel\Runtime\Collection\Collection;
use Propel\Runtime\Collection\ObjectCollection;
use Propel\Runtime\Connection\ConnectionInterface;
use Propel\Runtime\Exception\PropelException;
use Thelia\Model\Product;

/**
 * Base class that represents a query for the `option_product` table.
 *
 * @method     ChildOptionProductQuery orderById($order = Criteria::ASC) Order by the id column
 * @method     ChildOptionProductQuery orderByProductId($order = Criteria::ASC) Order by the product_id column
 * @method     ChildOptionProductQuery orderByIsCustomizable($order = Criteria::ASC) Order by the is_customizable column
 * @method     ChildOptionProductQuery orderByInputType($order = Criteria::ASC) Order by the input_type column
 * @method     ChildOptionProductQuery orderByIsRequired($order = Criteria::ASC) Order by the is_required column
 * @method     ChildOptionProductQuery orderByPriceType($order = Criteria::ASC) Order by the price_type column
 * @method     ChildOptionProductQuery orderByPercentage($order = Criteria::ASC) Order by the percentage column
 *
 * @method     ChildOptionProductQuery groupById() Group by the id column
 * @method     ChildOptionProductQuery groupByProductId() Group by the product_id column
 * @method     ChildOptionProductQuery groupByIsCustomizable() Group by the is_customizable column
 * @method     ChildOptionProductQuery groupByInputType() Group by the input_type column
 * @method     ChildOptionProductQuery groupByIsRequired() Group by the is_required column
 * @method     ChildOptionProductQuery groupByPriceType() Group by the price_type column
 * @method     ChildOptionProductQuery groupByPercentage() Group by the percentage column
 *
 * @method     ChildOptionProductQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     ChildOptionProductQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     ChildOptionProductQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     ChildOptionProductQuery leftJoinWith($relation) Adds a LEFT JOIN clause and with to the query
 * @method     ChildOptionProductQuery rightJoinWith($relation) Adds a RIGHT JOIN clause and with to the query
 * @method     ChildOptionProductQuery innerJoinWith($relation) Adds a INNER JOIN clause and with to the query
 *
 * @method     ChildOptionProductQuery leftJoinProduct($relationAlias = null) Adds a LEFT JOIN clause to the query using the Product relation
 * @method     ChildOptionProductQuery rightJoinProduct($relationAlias = null) Adds a RIGHT JOIN clause to the query using the Product relation
 * @method     ChildOptionProductQuery innerJoinProduct($relationAlias = null) Adds a INNER JOIN clause to the query using the Product relation
 *
 * @method     ChildOptionProductQuery joinWithProduct($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the Product relation
 *
 * @method     ChildOptionProductQuery leftJoinWithProduct() Adds a LEFT JOIN clause and with to the query using the Product relation
 * @method     ChildOptionProductQuery rightJoinWithProduct() Adds a RIGHT JOIN clause and with to the query using the Product relation
 * @method     ChildOptionProductQuery innerJoinWithProduct() Adds a INNER JOIN clause and with to the query using the Product relation
 *
 * @method     ChildOptionProductQuery leftJoinOptionChoice($relationAlias = null) Adds a LEFT JOIN clause to the query using the OptionChoice relation
 * @method     ChildOptionProductQuery rightJoinOptionChoice($relationAlias = null) Adds a RIGHT JOIN clause to the query using the OptionChoice relation
 * @method     ChildOptionProductQuery innerJoinOptionChoice($relationAlias = null) Adds a INNER JOIN clause to the query using the OptionChoice relation
 *
 * @method     ChildOptionProductQuery joinWithOptionChoice($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the OptionChoice relation
 *
 * @method     ChildOptionProductQuery leftJoinWithOptionChoice() Adds a LEFT JOIN clause and with to the query using the OptionChoice relation
 * @method     ChildOptionProductQuery rightJoinWithOptionChoice() Adds a RIGHT JOIN clause and with to the query using the OptionChoice relation
 * @method     ChildOptionProductQuery innerJoinWithOptionChoice() Adds a INNER JOIN clause and with to the query using the OptionChoice relation
 *
 * @method     ChildOptionProductQuery leftJoinOptionFile($relationAlias = null) Adds a LEFT JOIN clause to the query using the OptionFile relation
 * @method     ChildOptionProductQuery rightJoinOptionFile($relationAlias = null) Adds a RIGHT JOIN clause to the query using the OptionFile relation
 * @method     ChildOptionProductQuery innerJoinOptionFile($relationAlias = null) Adds a INNER JOIN clause to the query using the OptionFile relation
 *
 * @method     ChildOptionProductQuery joinWithOptionFile($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the OptionFile relation
 *
 * @method     ChildOptionProductQuery leftJoinWithOptionFile() Adds a LEFT JOIN clause and with to the query using the OptionFile relation
 * @method     ChildOptionProductQuery rightJoinWithOptionFile() Adds a RIGHT JOIN clause and with to the query using the OptionFile relation
 * @method     ChildOptionProductQuery innerJoinWithOptionFile() Adds a INNER JOIN clause and with to the query using the OptionFile relation
 *
 * @method     ChildOptionProductQuery leftJoinProductAvailableOption($relationAlias = null) Adds a LEFT JOIN clause to the query using the ProductAvailableOption relation
 * @method     ChildOptionProductQuery rightJoinProductAvailableOption($relationAlias = null) Adds a RIGHT JOIN clause to the query using the ProductAvailableOption relation
 * @method     ChildOptionProductQuery innerJoinProductAvailableOption($relationAlias = null) Adds a INNER JOIN clause to the query using the ProductAvailableOption relation
 *
 * @method     ChildOptionProductQuery joinWithProductAvailableOption($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the ProductAvailableOption relation
 *
 * @method     ChildOptionProductQuery leftJoinWithProductAvailableOption() Adds a LEFT JOIN clause and with to the query using the ProductAvailableOption relation
 * @method     ChildOptionProductQuery rightJoinWithProductAvailableOption() Adds a RIGHT JOIN clause and with to the query using the ProductAvailableOption relation
 * @method     ChildOptionProductQuery innerJoinWithProductAvailableOption() Adds a INNER JOIN clause and with to the query using the ProductAvailableOption relation
 *
 * @method     ChildOptionProductQuery leftJoinCategoryAvailableOption($relationAlias = null) Adds a LEFT JOIN clause to the query using the CategoryAvailableOption relation
 * @method     ChildOptionProductQuery rightJoinCategoryAvailableOption($relationAlias = null) Adds a RIGHT JOIN clause to the query using the CategoryAvailableOption relation
 * @method     ChildOptionProductQuery innerJoinCategoryAvailableOption($relationAlias = null) Adds a INNER JOIN clause to the query using the CategoryAvailableOption relation
 *
 * @method     ChildOptionProductQuery joinWithCategoryAvailableOption($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the CategoryAvailableOption relation
 *
 * @method     ChildOptionProductQuery leftJoinWithCategoryAvailableOption() Adds a LEFT JOIN clause and with to the query using the CategoryAvailableOption relation
 * @method     ChildOptionProductQuery rightJoinWithCategoryAvailableOption() Adds a RIGHT JOIN clause and with to the query using the CategoryAvailableOption relation
 * @method     ChildOptionProductQuery innerJoinWithCategoryAvailableOption() Adds a INNER JOIN clause and with to the query using the CategoryAvailableOption relation
 *
 * @method     ChildOptionProductQuery leftJoinTemplateAvailableOption($relationAlias = null) Adds a LEFT JOIN clause to the query using the TemplateAvailableOption relation
 * @method     ChildOptionProductQuery rightJoinTemplateAvailableOption($relationAlias = null) Adds a RIGHT JOIN clause to the query using the TemplateAvailableOption relation
 * @method     ChildOptionProductQuery innerJoinTemplateAvailableOption($relationAlias = null) Adds a INNER JOIN clause to the query using the TemplateAvailableOption relation
 *
 * @method     ChildOptionProductQuery joinWithTemplateAvailableOption($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the TemplateAvailableOption relation
 *
 * @method     ChildOptionProductQuery leftJoinWithTemplateAvailableOption() Adds a LEFT JOIN clause and with to the query using the TemplateAvailableOption relation
 * @method     ChildOptionProductQuery rightJoinWithTemplateAvailableOption() Adds a RIGHT JOIN clause and with to the query using the TemplateAvailableOption relation
 * @method     ChildOptionProductQuery innerJoinWithTemplateAvailableOption() Adds a INNER JOIN clause and with to the query using the TemplateAvailableOption relation
 *
 * @method     \Thelia\Model\ProductQuery|\Option\Model\OptionChoiceQuery|\Option\Model\OptionFileQuery|\Option\Model\ProductAvailableOptionQuery|\Option\Model\CategoryAvailableOptionQuery|\Option\Model\TemplateAvailableOptionQuery endUse() Finalizes a secondary criteria and merges it with its primary Criteria
 *
 * @method     ChildOptionProduct|null findOne(?ConnectionInterface $con = null) Return the first ChildOptionProduct matching the query
 * @method     ChildOptionProduct findOneOrCreate(?ConnectionInterface $con = null) Return the first ChildOptionProduct matching the query, or a new ChildOptionProduct object populated from the query conditions when no match is found
 *
 * @method     ChildOptionProduct|null findOneById(int $id) Return the first ChildOptionProduct filtered by the id column
 * @method     ChildOptionProduct|null findOneByProductId(int $product_id) Return the first ChildOptionProduct filtered by the product_id column
 * @method     ChildOptionProduct|null findOneByIsCustomizable(boolean $is_customizable) Return the first ChildOptionProduct filtered by the is_customizable column
 * @method     ChildOptionProduct|null findOneByInputType(string $input_type) Return the first ChildOptionProduct filtered by the input_type column
 * @method     ChildOptionProduct|null findOneByIsRequired(boolean $is_required) Return the first ChildOptionProduct filtered by the is_required column
 * @method     ChildOptionProduct|null findOneByPriceType(string $price_type) Return the first ChildOptionProduct filtered by the price_type column
 * @method     ChildOptionProduct|null findOneByPercentage(string $percentage) Return the first ChildOptionProduct filtered by the percentage column
 *
 * @method     ChildOptionProduct requirePk($key, ?ConnectionInterface $con = null) Return the ChildOptionProduct by primary key and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionProduct requireOne(?ConnectionInterface $con = null) Return the first ChildOptionProduct matching the query and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 *
 * @method     ChildOptionProduct requireOneById(int $id) Return the first ChildOptionProduct filtered by the id column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionProduct requireOneByProductId(int $product_id) Return the first ChildOptionProduct filtered by the product_id column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionProduct requireOneByIsCustomizable(boolean $is_customizable) Return the first ChildOptionProduct filtered by the is_customizable column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionProduct requireOneByInputType(string $input_type) Return the first ChildOptionProduct filtered by the input_type column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionProduct requireOneByIsRequired(boolean $is_required) Return the first ChildOptionProduct filtered by the is_required column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionProduct requireOneByPriceType(string $price_type) Return the first ChildOptionProduct filtered by the price_type column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionProduct requireOneByPercentage(string $percentage) Return the first ChildOptionProduct filtered by the percentage column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 *
 * @method     ChildOptionProduct[]|Collection find(?ConnectionInterface $con = null) Return ChildOptionProduct objects based on current ModelCriteria
 * @psalm-method Collection&\Traversable<ChildOptionProduct> find(?ConnectionInterface $con = null) Return ChildOptionProduct objects based on current ModelCriteria
 *
 * @method     ChildOptionProduct[]|Collection findById(int|array<int> $id) Return ChildOptionProduct objects filtered by the id column
 * @psalm-method Collection&\Traversable<ChildOptionProduct> findById(int|array<int> $id) Return ChildOptionProduct objects filtered by the id column
 * @method     ChildOptionProduct[]|Collection findByProductId(int|array<int> $product_id) Return ChildOptionProduct objects filtered by the product_id column
 * @psalm-method Collection&\Traversable<ChildOptionProduct> findByProductId(int|array<int> $product_id) Return ChildOptionProduct objects filtered by the product_id column
 * @method     ChildOptionProduct[]|Collection findByIsCustomizable(boolean|array<boolean> $is_customizable) Return ChildOptionProduct objects filtered by the is_customizable column
 * @psalm-method Collection&\Traversable<ChildOptionProduct> findByIsCustomizable(boolean|array<boolean> $is_customizable) Return ChildOptionProduct objects filtered by the is_customizable column
 * @method     ChildOptionProduct[]|Collection findByInputType(string|array<string> $input_type) Return ChildOptionProduct objects filtered by the input_type column
 * @psalm-method Collection&\Traversable<ChildOptionProduct> findByInputType(string|array<string> $input_type) Return ChildOptionProduct objects filtered by the input_type column
 * @method     ChildOptionProduct[]|Collection findByIsRequired(boolean|array<boolean> $is_required) Return ChildOptionProduct objects filtered by the is_required column
 * @psalm-method Collection&\Traversable<ChildOptionProduct> findByIsRequired(boolean|array<boolean> $is_required) Return ChildOptionProduct objects filtered by the is_required column
 * @method     ChildOptionProduct[]|Collection findByPriceType(string|array<string> $price_type) Return ChildOptionProduct objects filtered by the price_type column
 * @psalm-method Collection&\Traversable<ChildOptionProduct> findByPriceType(string|array<string> $price_type) Return ChildOptionProduct objects filtered by the price_type column
 * @method     ChildOptionProduct[]|Collection findByPercentage(string|array<string> $percentage) Return ChildOptionProduct objects filtered by the percentage column
 * @psalm-method Collection&\Traversable<ChildOptionProduct> findByPercentage(string|array<string> $percentage) Return ChildOptionProduct objects filtered by the percentage column
 *
 * @method     ChildOptionProduct[]|\Propel\Runtime\Util\PropelModelPager paginate($page = 1, $maxPerPage = 10, ?ConnectionInterface $con = null) Issue a SELECT query based on the current ModelCriteria and uses a page and a maximum number of results per page to compute an offset and a limit
 * @psalm-method \Propel\Runtime\Util\PropelModelPager&\Traversable<ChildOptionProduct> paginate($page = 1, $maxPerPage = 10, ?ConnectionInterface $con = null) Issue a SELECT query based on the current ModelCriteria and uses a page and a maximum number of results per page to compute an offset and a limit
 */
abstract class OptionProductQuery extends ModelCriteria
{
    protected $entityNotFoundExceptionClass = '\\Propel\\Runtime\\Exception\\EntityNotFoundException';

    /**
     * Initializes internal state of \Option\Model\Base\OptionProductQuery object.
     *
     * @param string $dbName The database name
     * @param string $modelName The phpName of a model, e.g. 'Book'
     * @param string $modelAlias The alias for the model in this query, e.g. 'b'
     */
    public function __construct($dbName = 'TheliaMain', $modelName = '\\Option\\Model\\OptionProduct', ?string $modelAlias = null)
    {
        parent::__construct($dbName, $modelName, $modelAlias);
    }

    /**
     * Returns a new ChildOptionProductQuery object.
     *
     * @param string $modelAlias The alias of a model in the query
     * @param Criteria $criteria Optional Criteria to build the query from
     *
     * @return ChildOptionProductQuery
     */
    public static function create(?string $modelAlias = null, ?Criteria $criteria = null): Criteria
    {
        if ($criteria instanceof ChildOptionProductQuery) {
            return $criteria;
        }
        $query = new ChildOptionProductQuery();
        if (null !== $modelAlias) {
            $query->setModelAlias($modelAlias);
        }
        if ($criteria instanceof Criteria) {
            $query->mergeWith($criteria);
        }

        return $query;
    }

    /**
     * Find object by primary key.
     * Propel uses the instance pool to skip the database if the object exists.
     * Go fast if the query is untouched.
     *
     * <code>
     * $obj  = $c->findPk(12, $con);
     * </code>
     *
     * @param mixed $key Primary key to use for the query
     * @param ConnectionInterface $con an optional connection object
     *
     * @return ChildOptionProduct|array|mixed the result, formatted by the current formatter
     */
    public function findPk($key, ?ConnectionInterface $con = null)
    {
        if ($key === null) {
            return null;
        }

        if ($con === null) {
            $con = Propel::getServiceContainer()->getReadConnection(OptionProductTableMap::DATABASE_NAME);
        }

        $this->basePreSelect($con);

        if (
            $this->formatter || $this->modelAlias || $this->with || $this->select
            || $this->selectColumns || $this->asColumns || $this->selectModifiers
            || $this->map || $this->having || $this->joins
        ) {
            return $this->findPkComplex($key, $con);
        }

        if ((null !== ($obj = OptionProductTableMap::getInstanceFromPool(null === $key || is_scalar($key) || is_callable([$key, '__toString']) ? (string) $key : $key)))) {
            // the object is already in the instance pool
            return $obj;
        }

        return $this->findPkSimple($key, $con);
    }

    /**
     * Find object by primary key using raw SQL to go fast.
     * Bypass doSelect() and the object formatter by using generated code.
     *
     * @param mixed $key Primary key to use for the query
     * @param ConnectionInterface $con A connection object
     *
     * @throws \Propel\Runtime\Exception\PropelException
     *
     * @return ChildOptionProduct A model object, or null if the key is not found
     */
    protected function findPkSimple($key, ConnectionInterface $con)
    {
        $sql = 'SELECT `id`, `product_id`, `is_customizable`, `input_type`, `is_required`, `price_type`, `percentage` FROM `option_product` WHERE `id` = :p0';
        try {
            $stmt = $con->prepare($sql);
            $stmt->bindValue(':p0', $key, PDO::PARAM_INT);
            $stmt->execute();
        } catch (Exception $e) {
            Propel::log($e->getMessage(), Propel::LOG_ERR);
            throw new PropelException(sprintf('Unable to execute SELECT statement [%s]', $sql), 0, $e);
        }
        $obj = null;
        if ($row = $stmt->fetch(\PDO::FETCH_NUM)) {
            /** @var ChildOptionProduct $obj */
            $obj = new ChildOptionProduct();
            $obj->hydrate($row);
            OptionProductTableMap::addInstanceToPool($obj, null === $key || is_scalar($key) || is_callable([$key, '__toString']) ? (string) $key : $key);
        }
        $stmt->closeCursor();

        return $obj;
    }

    /**
     * Find object by primary key.
     *
     * @param mixed $key Primary key to use for the query
     * @param ConnectionInterface $con A connection object
     *
     * @return ChildOptionProduct|array|mixed the result, formatted by the current formatter
     */
    protected function findPkComplex($key, ConnectionInterface $con)
    {
        // As the query uses a PK condition, no limit(1) is necessary.
        $criteria = $this->isKeepQuery() ? clone $this : $this;
        $dataFetcher = $criteria
            ->filterByPrimaryKey($key)
            ->doSelect($con);

        return $criteria->getFormatter()->init($criteria)->formatOne($dataFetcher);
    }

    /**
     * Find objects by primary key
     * <code>
     * $objs = $c->findPks(array(12, 56, 832), $con);
     * </code>
     * @param array $keys Primary keys to use for the query
     * @param ConnectionInterface $con an optional connection object
     *
     * @return Collection|array|mixed the list of results, formatted by the current formatter
     */
    public function findPks($keys, ?ConnectionInterface $con = null)
    {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getReadConnection($this->getDbName());
        }
        $this->basePreSelect($con);
        $criteria = $this->isKeepQuery() ? clone $this : $this;
        $dataFetcher = $criteria
            ->filterByPrimaryKeys($keys)
            ->doSelect($con);

        return $criteria->getFormatter()->init($criteria)->format($dataFetcher);
    }

    /**
     * Filter the query by primary key
     *
     * @param mixed $key Primary key to use for the query
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByPrimaryKey($key)
    {

        $this->addUsingAlias(OptionProductTableMap::COL_ID, $key, Criteria::EQUAL);

        return $this;
    }

    /**
     * Filter the query by a list of primary keys
     *
     * @param array|int $keys The list of primary key to use for the query
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByPrimaryKeys($keys)
    {

        $this->addUsingAlias(OptionProductTableMap::COL_ID, $keys, Criteria::IN);

        return $this;
    }

    /**
     * Filter the query on the id column
     *
     * Example usage:
     * <code>
     * $query->filterById(1234); // WHERE id = 1234
     * $query->filterById(array(12, 34)); // WHERE id IN (12, 34)
     * $query->filterById(array('min' => 12)); // WHERE id > 12
     * </code>
     *
     * @param mixed $id The value to use as filter.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterById($id = null, ?string $comparison = null)
    {
        if (is_array($id)) {
            $useMinMax = false;
            if (isset($id['min'])) {
                $this->addUsingAlias(OptionProductTableMap::COL_ID, $id['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($id['max'])) {
                $this->addUsingAlias(OptionProductTableMap::COL_ID, $id['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionProductTableMap::COL_ID, $id, $comparison);

        return $this;
    }

    /**
     * Filter the query on the product_id column
     *
     * Example usage:
     * <code>
     * $query->filterByProductId(1234); // WHERE product_id = 1234
     * $query->filterByProductId(array(12, 34)); // WHERE product_id IN (12, 34)
     * $query->filterByProductId(array('min' => 12)); // WHERE product_id > 12
     * </code>
     *
     * @see       filterByProduct()
     *
     * @param mixed $productId The value to use as filter.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByProductId($productId = null, ?string $comparison = null)
    {
        if (is_array($productId)) {
            $useMinMax = false;
            if (isset($productId['min'])) {
                $this->addUsingAlias(OptionProductTableMap::COL_PRODUCT_ID, $productId['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($productId['max'])) {
                $this->addUsingAlias(OptionProductTableMap::COL_PRODUCT_ID, $productId['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionProductTableMap::COL_PRODUCT_ID, $productId, $comparison);

        return $this;
    }

    /**
     * Filter the query on the is_customizable column
     *
     * Example usage:
     * <code>
     * $query->filterByIsCustomizable(true); // WHERE is_customizable = true
     * $query->filterByIsCustomizable('yes'); // WHERE is_customizable = true
     * </code>
     *
     * @param bool|string $isCustomizable The value to use as filter.
     *              Non-boolean arguments are converted using the following rules:
     *                * 1, '1', 'true',  'on',  and 'yes' are converted to boolean true
     *                * 0, '0', 'false', 'off', and 'no'  are converted to boolean false
     *              Check on string values is case insensitive (so 'FaLsE' is seen as 'false').
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByIsCustomizable($isCustomizable = null, ?string $comparison = null)
    {
        if (is_string($isCustomizable)) {
            $isCustomizable = in_array(strtolower($isCustomizable), array('false', 'off', '-', 'no', 'n', '0', ''), true) ? false : true;
        }

        $this->addUsingAlias(OptionProductTableMap::COL_IS_CUSTOMIZABLE, $isCustomizable, $comparison);

        return $this;
    }

    /**
     * Filter the query on the input_type column
     *
     * Example usage:
     * <code>
     * $query->filterByInputType('fooValue');   // WHERE input_type = 'fooValue'
     * $query->filterByInputType('%fooValue%', Criteria::LIKE); // WHERE input_type LIKE '%fooValue%'
     * $query->filterByInputType(['foo', 'bar']); // WHERE input_type IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $inputType The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByInputType($inputType = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($inputType)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionProductTableMap::COL_INPUT_TYPE, $inputType, $comparison);

        return $this;
    }

    /**
     * Filter the query on the is_required column
     *
     * Example usage:
     * <code>
     * $query->filterByIsRequired(true); // WHERE is_required = true
     * $query->filterByIsRequired('yes'); // WHERE is_required = true
     * </code>
     *
     * @param bool|string $isRequired The value to use as filter.
     *              Non-boolean arguments are converted using the following rules:
     *                * 1, '1', 'true',  'on',  and 'yes' are converted to boolean true
     *                * 0, '0', 'false', 'off', and 'no'  are converted to boolean false
     *              Check on string values is case insensitive (so 'FaLsE' is seen as 'false').
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByIsRequired($isRequired = null, ?string $comparison = null)
    {
        if (is_string($isRequired)) {
            $isRequired = in_array(strtolower($isRequired), array('false', 'off', '-', 'no', 'n', '0', ''), true) ? false : true;
        }

        $this->addUsingAlias(OptionProductTableMap::COL_IS_REQUIRED, $isRequired, $comparison);

        return $this;
    }

    /**
     * Filter the query on the price_type column
     *
     * Example usage:
     * <code>
     * $query->filterByPriceType('fooValue');   // WHERE price_type = 'fooValue'
     * $query->filterByPriceType('%fooValue%', Criteria::LIKE); // WHERE price_type LIKE '%fooValue%'
     * $query->filterByPriceType(['foo', 'bar']); // WHERE price_type IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $priceType The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByPriceType($priceType = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($priceType)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionProductTableMap::COL_PRICE_TYPE, $priceType, $comparison);

        return $this;
    }

    /**
     * Filter the query on the percentage column
     *
     * Example usage:
     * <code>
     * $query->filterByPercentage(1234); // WHERE percentage = 1234
     * $query->filterByPercentage(array(12, 34)); // WHERE percentage IN (12, 34)
     * $query->filterByPercentage(array('min' => 12)); // WHERE percentage > 12
     * </code>
     *
     * @param mixed $percentage The value to use as filter.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByPercentage($percentage = null, ?string $comparison = null)
    {
        if (is_array($percentage)) {
            $useMinMax = false;
            if (isset($percentage['min'])) {
                $this->addUsingAlias(OptionProductTableMap::COL_PERCENTAGE, $percentage['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($percentage['max'])) {
                $this->addUsingAlias(OptionProductTableMap::COL_PERCENTAGE, $percentage['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionProductTableMap::COL_PERCENTAGE, $percentage, $comparison);

        return $this;
    }

    /**
     * Filter the query by a related \Thelia\Model\Product object
     *
     * @param \Thelia\Model\Product|ObjectCollection $product The related object(s) to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @throws \Propel\Runtime\Exception\PropelException
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByProduct($product, ?string $comparison = null)
    {
        if ($product instanceof \Thelia\Model\Product) {
            return $this
                ->addUsingAlias(OptionProductTableMap::COL_PRODUCT_ID, $product->getId(), $comparison);
        } elseif ($product instanceof ObjectCollection) {
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }

            $this
                ->addUsingAlias(OptionProductTableMap::COL_PRODUCT_ID, $product->toKeyValue('PrimaryKey', 'Id'), $comparison);

            return $this;
        } else {
            throw new PropelException('filterByProduct() only accepts arguments of type \Thelia\Model\Product or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the Product relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinProduct(?string $relationAlias = null, ?string $joinType = Criteria::INNER_JOIN)
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('Product');

        // create a ModelJoin object for this join
        $join = new ModelJoin();
        $join->setJoinType($joinType);
        $join->setRelationMap($relationMap, $this->useAliasInSQL ? $this->getModelAlias() : null, $relationAlias);
        if ($previousJoin = $this->getPreviousJoin()) {
            $join->setPreviousJoin($previousJoin);
        }

        // add the ModelJoin to the current object
        if ($relationAlias) {
            $this->addAlias($relationAlias, $relationMap->getRightTable()->getName());
            $this->addJoinObject($join, $relationAlias);
        } else {
            $this->addJoinObject($join, 'Product');
        }

        return $this;
    }

    /**
     * Use the Product relation Product object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Thelia\Model\ProductQuery A secondary query class using the current class as primary query
     */
    public function useProductQuery(?string $relationAlias = null, string $joinType = Criteria::INNER_JOIN)
    {
        return $this
            ->joinProduct($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'Product', '\Thelia\Model\ProductQuery');
    }

    /**
     * Use the Product relation Product object
     *
     * @param callable(\Thelia\Model\ProductQuery):\Thelia\Model\ProductQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withProductQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = Criteria::INNER_JOIN
    ) {
        $relatedQuery = $this->useProductQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to Product table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Thelia\Model\ProductQuery The inner query object of the EXISTS statement
     */
    public function useProductExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Thelia\Model\ProductQuery */
        $q = $this->useExistsQuery('Product', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to Product table for a NOT EXISTS query.
     *
     * @see useProductExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Thelia\Model\ProductQuery The inner query object of the NOT EXISTS statement
     */
    public function useProductNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Thelia\Model\ProductQuery */
        $q = $this->useExistsQuery('Product', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to Product table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Thelia\Model\ProductQuery The inner query object of the IN statement
     */
    public function useInProductQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Thelia\Model\ProductQuery */
        $q = $this->useInQuery('Product', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to Product table for a NOT IN query.
     *
     * @see useProductInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Thelia\Model\ProductQuery The inner query object of the NOT IN statement
     */
    public function useNotInProductQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Thelia\Model\ProductQuery */
        $q = $this->useInQuery('Product', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Filter the query by a related \Option\Model\OptionChoice object
     *
     * @param \Option\Model\OptionChoice|ObjectCollection $optionChoice the related object to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByOptionChoice($optionChoice, ?string $comparison = null)
    {
        if ($optionChoice instanceof \Option\Model\OptionChoice) {
            $this
                ->addUsingAlias(OptionProductTableMap::COL_ID, $optionChoice->getOptionId(), $comparison);

            return $this;
        } elseif ($optionChoice instanceof ObjectCollection) {
            $this
                ->useOptionChoiceQuery()
                ->filterByPrimaryKeys($optionChoice->getPrimaryKeys())
                ->endUse();

            return $this;
        } else {
            throw new PropelException('filterByOptionChoice() only accepts arguments of type \Option\Model\OptionChoice or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the OptionChoice relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinOptionChoice(?string $relationAlias = null, ?string $joinType = Criteria::INNER_JOIN)
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('OptionChoice');

        // create a ModelJoin object for this join
        $join = new ModelJoin();
        $join->setJoinType($joinType);
        $join->setRelationMap($relationMap, $this->useAliasInSQL ? $this->getModelAlias() : null, $relationAlias);
        if ($previousJoin = $this->getPreviousJoin()) {
            $join->setPreviousJoin($previousJoin);
        }

        // add the ModelJoin to the current object
        if ($relationAlias) {
            $this->addAlias($relationAlias, $relationMap->getRightTable()->getName());
            $this->addJoinObject($join, $relationAlias);
        } else {
            $this->addJoinObject($join, 'OptionChoice');
        }

        return $this;
    }

    /**
     * Use the OptionChoice relation OptionChoice object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Option\Model\OptionChoiceQuery A secondary query class using the current class as primary query
     */
    public function useOptionChoiceQuery(?string $relationAlias = null, string $joinType = Criteria::INNER_JOIN)
    {
        return $this
            ->joinOptionChoice($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'OptionChoice', '\Option\Model\OptionChoiceQuery');
    }

    /**
     * Use the OptionChoice relation OptionChoice object
     *
     * @param callable(\Option\Model\OptionChoiceQuery):\Option\Model\OptionChoiceQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withOptionChoiceQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = Criteria::INNER_JOIN
    ) {
        $relatedQuery = $this->useOptionChoiceQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to OptionChoice table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Option\Model\OptionChoiceQuery The inner query object of the EXISTS statement
     */
    public function useOptionChoiceExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Option\Model\OptionChoiceQuery */
        $q = $this->useExistsQuery('OptionChoice', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to OptionChoice table for a NOT EXISTS query.
     *
     * @see useOptionChoiceExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionChoiceQuery The inner query object of the NOT EXISTS statement
     */
    public function useOptionChoiceNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionChoiceQuery */
        $q = $this->useExistsQuery('OptionChoice', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to OptionChoice table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Option\Model\OptionChoiceQuery The inner query object of the IN statement
     */
    public function useInOptionChoiceQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Option\Model\OptionChoiceQuery */
        $q = $this->useInQuery('OptionChoice', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to OptionChoice table for a NOT IN query.
     *
     * @see useOptionChoiceInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionChoiceQuery The inner query object of the NOT IN statement
     */
    public function useNotInOptionChoiceQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionChoiceQuery */
        $q = $this->useInQuery('OptionChoice', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Filter the query by a related \Option\Model\OptionFile object
     *
     * @param \Option\Model\OptionFile|ObjectCollection $optionFile the related object to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByOptionFile($optionFile, ?string $comparison = null)
    {
        if ($optionFile instanceof \Option\Model\OptionFile) {
            $this
                ->addUsingAlias(OptionProductTableMap::COL_ID, $optionFile->getOptionId(), $comparison);

            return $this;
        } elseif ($optionFile instanceof ObjectCollection) {
            $this
                ->useOptionFileQuery()
                ->filterByPrimaryKeys($optionFile->getPrimaryKeys())
                ->endUse();

            return $this;
        } else {
            throw new PropelException('filterByOptionFile() only accepts arguments of type \Option\Model\OptionFile or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the OptionFile relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinOptionFile(?string $relationAlias = null, ?string $joinType = Criteria::LEFT_JOIN)
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('OptionFile');

        // create a ModelJoin object for this join
        $join = new ModelJoin();
        $join->setJoinType($joinType);
        $join->setRelationMap($relationMap, $this->useAliasInSQL ? $this->getModelAlias() : null, $relationAlias);
        if ($previousJoin = $this->getPreviousJoin()) {
            $join->setPreviousJoin($previousJoin);
        }

        // add the ModelJoin to the current object
        if ($relationAlias) {
            $this->addAlias($relationAlias, $relationMap->getRightTable()->getName());
            $this->addJoinObject($join, $relationAlias);
        } else {
            $this->addJoinObject($join, 'OptionFile');
        }

        return $this;
    }

    /**
     * Use the OptionFile relation OptionFile object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Option\Model\OptionFileQuery A secondary query class using the current class as primary query
     */
    public function useOptionFileQuery(?string $relationAlias = null, string $joinType = Criteria::LEFT_JOIN)
    {
        return $this
            ->joinOptionFile($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'OptionFile', '\Option\Model\OptionFileQuery');
    }

    /**
     * Use the OptionFile relation OptionFile object
     *
     * @param callable(\Option\Model\OptionFileQuery):\Option\Model\OptionFileQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withOptionFileQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = Criteria::LEFT_JOIN
    ) {
        $relatedQuery = $this->useOptionFileQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to OptionFile table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Option\Model\OptionFileQuery The inner query object of the EXISTS statement
     */
    public function useOptionFileExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Option\Model\OptionFileQuery */
        $q = $this->useExistsQuery('OptionFile', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to OptionFile table for a NOT EXISTS query.
     *
     * @see useOptionFileExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionFileQuery The inner query object of the NOT EXISTS statement
     */
    public function useOptionFileNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionFileQuery */
        $q = $this->useExistsQuery('OptionFile', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to OptionFile table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Option\Model\OptionFileQuery The inner query object of the IN statement
     */
    public function useInOptionFileQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Option\Model\OptionFileQuery */
        $q = $this->useInQuery('OptionFile', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to OptionFile table for a NOT IN query.
     *
     * @see useOptionFileInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionFileQuery The inner query object of the NOT IN statement
     */
    public function useNotInOptionFileQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionFileQuery */
        $q = $this->useInQuery('OptionFile', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Filter the query by a related \Option\Model\ProductAvailableOption object
     *
     * @param \Option\Model\ProductAvailableOption|ObjectCollection $productAvailableOption the related object to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByProductAvailableOption($productAvailableOption, ?string $comparison = null)
    {
        if ($productAvailableOption instanceof \Option\Model\ProductAvailableOption) {
            $this
                ->addUsingAlias(OptionProductTableMap::COL_ID, $productAvailableOption->getOptionId(), $comparison);

            return $this;
        } elseif ($productAvailableOption instanceof ObjectCollection) {
            $this
                ->useProductAvailableOptionQuery()
                ->filterByPrimaryKeys($productAvailableOption->getPrimaryKeys())
                ->endUse();

            return $this;
        } else {
            throw new PropelException('filterByProductAvailableOption() only accepts arguments of type \Option\Model\ProductAvailableOption or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the ProductAvailableOption relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinProductAvailableOption(?string $relationAlias = null, ?string $joinType = Criteria::INNER_JOIN)
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('ProductAvailableOption');

        // create a ModelJoin object for this join
        $join = new ModelJoin();
        $join->setJoinType($joinType);
        $join->setRelationMap($relationMap, $this->useAliasInSQL ? $this->getModelAlias() : null, $relationAlias);
        if ($previousJoin = $this->getPreviousJoin()) {
            $join->setPreviousJoin($previousJoin);
        }

        // add the ModelJoin to the current object
        if ($relationAlias) {
            $this->addAlias($relationAlias, $relationMap->getRightTable()->getName());
            $this->addJoinObject($join, $relationAlias);
        } else {
            $this->addJoinObject($join, 'ProductAvailableOption');
        }

        return $this;
    }

    /**
     * Use the ProductAvailableOption relation ProductAvailableOption object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Option\Model\ProductAvailableOptionQuery A secondary query class using the current class as primary query
     */
    public function useProductAvailableOptionQuery(?string $relationAlias = null, string $joinType = Criteria::INNER_JOIN)
    {
        return $this
            ->joinProductAvailableOption($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'ProductAvailableOption', '\Option\Model\ProductAvailableOptionQuery');
    }

    /**
     * Use the ProductAvailableOption relation ProductAvailableOption object
     *
     * @param callable(\Option\Model\ProductAvailableOptionQuery):\Option\Model\ProductAvailableOptionQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withProductAvailableOptionQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = Criteria::INNER_JOIN
    ) {
        $relatedQuery = $this->useProductAvailableOptionQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to ProductAvailableOption table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Option\Model\ProductAvailableOptionQuery The inner query object of the EXISTS statement
     */
    public function useProductAvailableOptionExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Option\Model\ProductAvailableOptionQuery */
        $q = $this->useExistsQuery('ProductAvailableOption', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to ProductAvailableOption table for a NOT EXISTS query.
     *
     * @see useProductAvailableOptionExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\ProductAvailableOptionQuery The inner query object of the NOT EXISTS statement
     */
    public function useProductAvailableOptionNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\ProductAvailableOptionQuery */
        $q = $this->useExistsQuery('ProductAvailableOption', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to ProductAvailableOption table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Option\Model\ProductAvailableOptionQuery The inner query object of the IN statement
     */
    public function useInProductAvailableOptionQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Option\Model\ProductAvailableOptionQuery */
        $q = $this->useInQuery('ProductAvailableOption', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to ProductAvailableOption table for a NOT IN query.
     *
     * @see useProductAvailableOptionInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\ProductAvailableOptionQuery The inner query object of the NOT IN statement
     */
    public function useNotInProductAvailableOptionQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\ProductAvailableOptionQuery */
        $q = $this->useInQuery('ProductAvailableOption', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Filter the query by a related \Option\Model\CategoryAvailableOption object
     *
     * @param \Option\Model\CategoryAvailableOption|ObjectCollection $categoryAvailableOption the related object to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByCategoryAvailableOption($categoryAvailableOption, ?string $comparison = null)
    {
        if ($categoryAvailableOption instanceof \Option\Model\CategoryAvailableOption) {
            $this
                ->addUsingAlias(OptionProductTableMap::COL_ID, $categoryAvailableOption->getOptionId(), $comparison);

            return $this;
        } elseif ($categoryAvailableOption instanceof ObjectCollection) {
            $this
                ->useCategoryAvailableOptionQuery()
                ->filterByPrimaryKeys($categoryAvailableOption->getPrimaryKeys())
                ->endUse();

            return $this;
        } else {
            throw new PropelException('filterByCategoryAvailableOption() only accepts arguments of type \Option\Model\CategoryAvailableOption or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the CategoryAvailableOption relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinCategoryAvailableOption(?string $relationAlias = null, ?string $joinType = Criteria::INNER_JOIN)
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('CategoryAvailableOption');

        // create a ModelJoin object for this join
        $join = new ModelJoin();
        $join->setJoinType($joinType);
        $join->setRelationMap($relationMap, $this->useAliasInSQL ? $this->getModelAlias() : null, $relationAlias);
        if ($previousJoin = $this->getPreviousJoin()) {
            $join->setPreviousJoin($previousJoin);
        }

        // add the ModelJoin to the current object
        if ($relationAlias) {
            $this->addAlias($relationAlias, $relationMap->getRightTable()->getName());
            $this->addJoinObject($join, $relationAlias);
        } else {
            $this->addJoinObject($join, 'CategoryAvailableOption');
        }

        return $this;
    }

    /**
     * Use the CategoryAvailableOption relation CategoryAvailableOption object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Option\Model\CategoryAvailableOptionQuery A secondary query class using the current class as primary query
     */
    public function useCategoryAvailableOptionQuery(?string $relationAlias = null, string $joinType = Criteria::INNER_JOIN)
    {
        return $this
            ->joinCategoryAvailableOption($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'CategoryAvailableOption', '\Option\Model\CategoryAvailableOptionQuery');
    }

    /**
     * Use the CategoryAvailableOption relation CategoryAvailableOption object
     *
     * @param callable(\Option\Model\CategoryAvailableOptionQuery):\Option\Model\CategoryAvailableOptionQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withCategoryAvailableOptionQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = Criteria::INNER_JOIN
    ) {
        $relatedQuery = $this->useCategoryAvailableOptionQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to CategoryAvailableOption table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Option\Model\CategoryAvailableOptionQuery The inner query object of the EXISTS statement
     */
    public function useCategoryAvailableOptionExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Option\Model\CategoryAvailableOptionQuery */
        $q = $this->useExistsQuery('CategoryAvailableOption', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to CategoryAvailableOption table for a NOT EXISTS query.
     *
     * @see useCategoryAvailableOptionExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\CategoryAvailableOptionQuery The inner query object of the NOT EXISTS statement
     */
    public function useCategoryAvailableOptionNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\CategoryAvailableOptionQuery */
        $q = $this->useExistsQuery('CategoryAvailableOption', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to CategoryAvailableOption table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Option\Model\CategoryAvailableOptionQuery The inner query object of the IN statement
     */
    public function useInCategoryAvailableOptionQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Option\Model\CategoryAvailableOptionQuery */
        $q = $this->useInQuery('CategoryAvailableOption', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to CategoryAvailableOption table for a NOT IN query.
     *
     * @see useCategoryAvailableOptionInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\CategoryAvailableOptionQuery The inner query object of the NOT IN statement
     */
    public function useNotInCategoryAvailableOptionQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\CategoryAvailableOptionQuery */
        $q = $this->useInQuery('CategoryAvailableOption', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Filter the query by a related \Option\Model\TemplateAvailableOption object
     *
     * @param \Option\Model\TemplateAvailableOption|ObjectCollection $templateAvailableOption the related object to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByTemplateAvailableOption($templateAvailableOption, ?string $comparison = null)
    {
        if ($templateAvailableOption instanceof \Option\Model\TemplateAvailableOption) {
            $this
                ->addUsingAlias(OptionProductTableMap::COL_ID, $templateAvailableOption->getOptionId(), $comparison);

            return $this;
        } elseif ($templateAvailableOption instanceof ObjectCollection) {
            $this
                ->useTemplateAvailableOptionQuery()
                ->filterByPrimaryKeys($templateAvailableOption->getPrimaryKeys())
                ->endUse();

            return $this;
        } else {
            throw new PropelException('filterByTemplateAvailableOption() only accepts arguments of type \Option\Model\TemplateAvailableOption or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the TemplateAvailableOption relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinTemplateAvailableOption(?string $relationAlias = null, ?string $joinType = Criteria::INNER_JOIN)
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('TemplateAvailableOption');

        // create a ModelJoin object for this join
        $join = new ModelJoin();
        $join->setJoinType($joinType);
        $join->setRelationMap($relationMap, $this->useAliasInSQL ? $this->getModelAlias() : null, $relationAlias);
        if ($previousJoin = $this->getPreviousJoin()) {
            $join->setPreviousJoin($previousJoin);
        }

        // add the ModelJoin to the current object
        if ($relationAlias) {
            $this->addAlias($relationAlias, $relationMap->getRightTable()->getName());
            $this->addJoinObject($join, $relationAlias);
        } else {
            $this->addJoinObject($join, 'TemplateAvailableOption');
        }

        return $this;
    }

    /**
     * Use the TemplateAvailableOption relation TemplateAvailableOption object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Option\Model\TemplateAvailableOptionQuery A secondary query class using the current class as primary query
     */
    public function useTemplateAvailableOptionQuery(?string $relationAlias = null, string $joinType = Criteria::INNER_JOIN)
    {
        return $this
            ->joinTemplateAvailableOption($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'TemplateAvailableOption', '\Option\Model\TemplateAvailableOptionQuery');
    }

    /**
     * Use the TemplateAvailableOption relation TemplateAvailableOption object
     *
     * @param callable(\Option\Model\TemplateAvailableOptionQuery):\Option\Model\TemplateAvailableOptionQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withTemplateAvailableOptionQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = Criteria::INNER_JOIN
    ) {
        $relatedQuery = $this->useTemplateAvailableOptionQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to TemplateAvailableOption table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Option\Model\TemplateAvailableOptionQuery The inner query object of the EXISTS statement
     */
    public function useTemplateAvailableOptionExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Option\Model\TemplateAvailableOptionQuery */
        $q = $this->useExistsQuery('TemplateAvailableOption', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to TemplateAvailableOption table for a NOT EXISTS query.
     *
     * @see useTemplateAvailableOptionExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\TemplateAvailableOptionQuery The inner query object of the NOT EXISTS statement
     */
    public function useTemplateAvailableOptionNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\TemplateAvailableOptionQuery */
        $q = $this->useExistsQuery('TemplateAvailableOption', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to TemplateAvailableOption table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Option\Model\TemplateAvailableOptionQuery The inner query object of the IN statement
     */
    public function useInTemplateAvailableOptionQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Option\Model\TemplateAvailableOptionQuery */
        $q = $this->useInQuery('TemplateAvailableOption', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to TemplateAvailableOption table for a NOT IN query.
     *
     * @see useTemplateAvailableOptionInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\TemplateAvailableOptionQuery The inner query object of the NOT IN statement
     */
    public function useNotInTemplateAvailableOptionQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\TemplateAvailableOptionQuery */
        $q = $this->useInQuery('TemplateAvailableOption', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Exclude object from result
     *
     * @param ChildOptionProduct $optionProduct Object to remove from the list of results
     *
     * @return $this The current query, for fluid interface
     */
    public function prune($optionProduct = null)
    {
        if ($optionProduct) {
            $this->addUsingAlias(OptionProductTableMap::COL_ID, $optionProduct->getId(), Criteria::NOT_EQUAL);
        }

        return $this;
    }

    /**
     * Deletes all rows from the option_product table.
     *
     * @param ConnectionInterface $con the connection to use
     * @return int The number of affected rows (if supported by underlying database driver).
     */
    public function doDeleteAll(?ConnectionInterface $con = null): int
    {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionProductTableMap::DATABASE_NAME);
        }

        // use transaction because $criteria could contain info
        // for more than one table or we could emulating ON DELETE CASCADE, etc.
        return $con->transaction(function () use ($con) {
            $affectedRows = 0; // initialize var to track total num of affected rows
            $affectedRows += parent::doDeleteAll($con);
            // Because this db requires some delete cascade/set null emulation, we have to
            // clear the cached instance *after* the emulation has happened (since
            // instances get re-added by the select statement contained therein).
            OptionProductTableMap::clearInstancePool();
            OptionProductTableMap::clearRelatedInstancePool();

            return $affectedRows;
        });
    }

    /**
     * Performs a DELETE on the database based on the current ModelCriteria
     *
     * @param ConnectionInterface $con the connection to use
     * @return int The number of affected rows (if supported by underlying database driver).  This includes CASCADE-related rows
     *                         if supported by native driver or if emulated using Propel.
     * @throws \Propel\Runtime\Exception\PropelException Any exceptions caught during processing will be
     *                         rethrown wrapped into a PropelException.
     */
    public function delete(?ConnectionInterface $con = null): int
    {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionProductTableMap::DATABASE_NAME);
        }

        $criteria = $this;

        // Set the correct dbName
        $criteria->setDbName(OptionProductTableMap::DATABASE_NAME);

        // use transaction because $criteria could contain info
        // for more than one table or we could emulating ON DELETE CASCADE, etc.
        return $con->transaction(function () use ($con, $criteria) {
            $affectedRows = 0; // initialize var to track total num of affected rows

            OptionProductTableMap::removeInstanceFromPool($criteria);

            $affectedRows += ModelCriteria::delete($con);
            OptionProductTableMap::clearRelatedInstancePool();

            return $affectedRows;
        });
    }

}
