<?php

namespace Option\Model\Base;

use \Exception;
use \PDO;
use Option\Model\OptionFile as ChildOptionFile;
use Option\Model\OptionFileQuery as ChildOptionFileQuery;
use Option\Model\Map\OptionFileTableMap;
use Propel\Runtime\Propel;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\ActiveQuery\ModelCriteria;
use Propel\Runtime\ActiveQuery\ModelJoin;
use Propel\Runtime\Collection\Collection;
use Propel\Runtime\Collection\ObjectCollection;
use Propel\Runtime\Connection\ConnectionInterface;
use Propel\Runtime\Exception\PropelException;

/**
 * Base class that represents a query for the `option_file` table.
 *
 * @method     ChildOptionFileQuery orderById($order = Criteria::ASC) Order by the id column
 * @method     ChildOptionFileQuery orderByToken($order = Criteria::ASC) Order by the token column
 * @method     ChildOptionFileQuery orderByOptionId($order = Criteria::ASC) Order by the option_id column
 * @method     ChildOptionFileQuery orderByOriginalName($order = Criteria::ASC) Order by the original_name column
 * @method     ChildOptionFileQuery orderByStoredName($order = Criteria::ASC) Order by the stored_name column
 * @method     ChildOptionFileQuery orderByMimeType($order = Criteria::ASC) Order by the mime_type column
 * @method     ChildOptionFileQuery orderBySize($order = Criteria::ASC) Order by the size column
 * @method     ChildOptionFileQuery orderBySender($order = Criteria::ASC) Order by the sender column
 * @method     ChildOptionFileQuery orderByCreatedAt($order = Criteria::ASC) Order by the created_at column
 * @method     ChildOptionFileQuery orderByUpdatedAt($order = Criteria::ASC) Order by the updated_at column
 *
 * @method     ChildOptionFileQuery groupById() Group by the id column
 * @method     ChildOptionFileQuery groupByToken() Group by the token column
 * @method     ChildOptionFileQuery groupByOptionId() Group by the option_id column
 * @method     ChildOptionFileQuery groupByOriginalName() Group by the original_name column
 * @method     ChildOptionFileQuery groupByStoredName() Group by the stored_name column
 * @method     ChildOptionFileQuery groupByMimeType() Group by the mime_type column
 * @method     ChildOptionFileQuery groupBySize() Group by the size column
 * @method     ChildOptionFileQuery groupBySender() Group by the sender column
 * @method     ChildOptionFileQuery groupByCreatedAt() Group by the created_at column
 * @method     ChildOptionFileQuery groupByUpdatedAt() Group by the updated_at column
 *
 * @method     ChildOptionFileQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     ChildOptionFileQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     ChildOptionFileQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     ChildOptionFileQuery leftJoinWith($relation) Adds a LEFT JOIN clause and with to the query
 * @method     ChildOptionFileQuery rightJoinWith($relation) Adds a RIGHT JOIN clause and with to the query
 * @method     ChildOptionFileQuery innerJoinWith($relation) Adds a INNER JOIN clause and with to the query
 *
 * @method     ChildOptionFileQuery leftJoinOptionProduct($relationAlias = null) Adds a LEFT JOIN clause to the query using the OptionProduct relation
 * @method     ChildOptionFileQuery rightJoinOptionProduct($relationAlias = null) Adds a RIGHT JOIN clause to the query using the OptionProduct relation
 * @method     ChildOptionFileQuery innerJoinOptionProduct($relationAlias = null) Adds a INNER JOIN clause to the query using the OptionProduct relation
 *
 * @method     ChildOptionFileQuery joinWithOptionProduct($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the OptionProduct relation
 *
 * @method     ChildOptionFileQuery leftJoinWithOptionProduct() Adds a LEFT JOIN clause and with to the query using the OptionProduct relation
 * @method     ChildOptionFileQuery rightJoinWithOptionProduct() Adds a RIGHT JOIN clause and with to the query using the OptionProduct relation
 * @method     ChildOptionFileQuery innerJoinWithOptionProduct() Adds a INNER JOIN clause and with to the query using the OptionProduct relation
 *
 * @method     ChildOptionFileQuery leftJoinOptionCartItemOrderProduct($relationAlias = null) Adds a LEFT JOIN clause to the query using the OptionCartItemOrderProduct relation
 * @method     ChildOptionFileQuery rightJoinOptionCartItemOrderProduct($relationAlias = null) Adds a RIGHT JOIN clause to the query using the OptionCartItemOrderProduct relation
 * @method     ChildOptionFileQuery innerJoinOptionCartItemOrderProduct($relationAlias = null) Adds a INNER JOIN clause to the query using the OptionCartItemOrderProduct relation
 *
 * @method     ChildOptionFileQuery joinWithOptionCartItemOrderProduct($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the OptionCartItemOrderProduct relation
 *
 * @method     ChildOptionFileQuery leftJoinWithOptionCartItemOrderProduct() Adds a LEFT JOIN clause and with to the query using the OptionCartItemOrderProduct relation
 * @method     ChildOptionFileQuery rightJoinWithOptionCartItemOrderProduct() Adds a RIGHT JOIN clause and with to the query using the OptionCartItemOrderProduct relation
 * @method     ChildOptionFileQuery innerJoinWithOptionCartItemOrderProduct() Adds a INNER JOIN clause and with to the query using the OptionCartItemOrderProduct relation
 *
 * @method     \Option\Model\OptionProductQuery|\Option\Model\OptionCartItemOrderProductQuery endUse() Finalizes a secondary criteria and merges it with its primary Criteria
 *
 * @method     ChildOptionFile|null findOne(?ConnectionInterface $con = null) Return the first ChildOptionFile matching the query
 * @method     ChildOptionFile findOneOrCreate(?ConnectionInterface $con = null) Return the first ChildOptionFile matching the query, or a new ChildOptionFile object populated from the query conditions when no match is found
 *
 * @method     ChildOptionFile|null findOneById(int $id) Return the first ChildOptionFile filtered by the id column
 * @method     ChildOptionFile|null findOneByToken(string $token) Return the first ChildOptionFile filtered by the token column
 * @method     ChildOptionFile|null findOneByOptionId(int $option_id) Return the first ChildOptionFile filtered by the option_id column
 * @method     ChildOptionFile|null findOneByOriginalName(string $original_name) Return the first ChildOptionFile filtered by the original_name column
 * @method     ChildOptionFile|null findOneByStoredName(string $stored_name) Return the first ChildOptionFile filtered by the stored_name column
 * @method     ChildOptionFile|null findOneByMimeType(string $mime_type) Return the first ChildOptionFile filtered by the mime_type column
 * @method     ChildOptionFile|null findOneBySize(int $size) Return the first ChildOptionFile filtered by the size column
 * @method     ChildOptionFile|null findOneBySender(string $sender) Return the first ChildOptionFile filtered by the sender column
 * @method     ChildOptionFile|null findOneByCreatedAt(string $created_at) Return the first ChildOptionFile filtered by the created_at column
 * @method     ChildOptionFile|null findOneByUpdatedAt(string $updated_at) Return the first ChildOptionFile filtered by the updated_at column
 *
 * @method     ChildOptionFile requirePk($key, ?ConnectionInterface $con = null) Return the ChildOptionFile by primary key and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOne(?ConnectionInterface $con = null) Return the first ChildOptionFile matching the query and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 *
 * @method     ChildOptionFile requireOneById(int $id) Return the first ChildOptionFile filtered by the id column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneByToken(string $token) Return the first ChildOptionFile filtered by the token column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneByOptionId(int $option_id) Return the first ChildOptionFile filtered by the option_id column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneByOriginalName(string $original_name) Return the first ChildOptionFile filtered by the original_name column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneByStoredName(string $stored_name) Return the first ChildOptionFile filtered by the stored_name column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneByMimeType(string $mime_type) Return the first ChildOptionFile filtered by the mime_type column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneBySize(int $size) Return the first ChildOptionFile filtered by the size column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneBySender(string $sender) Return the first ChildOptionFile filtered by the sender column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneByCreatedAt(string $created_at) Return the first ChildOptionFile filtered by the created_at column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionFile requireOneByUpdatedAt(string $updated_at) Return the first ChildOptionFile filtered by the updated_at column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 *
 * @method     ChildOptionFile[]|Collection find(?ConnectionInterface $con = null) Return ChildOptionFile objects based on current ModelCriteria
 * @psalm-method Collection&\Traversable<ChildOptionFile> find(?ConnectionInterface $con = null) Return ChildOptionFile objects based on current ModelCriteria
 *
 * @method     ChildOptionFile[]|Collection findById(int|array<int> $id) Return ChildOptionFile objects filtered by the id column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findById(int|array<int> $id) Return ChildOptionFile objects filtered by the id column
 * @method     ChildOptionFile[]|Collection findByToken(string|array<string> $token) Return ChildOptionFile objects filtered by the token column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findByToken(string|array<string> $token) Return ChildOptionFile objects filtered by the token column
 * @method     ChildOptionFile[]|Collection findByOptionId(int|array<int> $option_id) Return ChildOptionFile objects filtered by the option_id column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findByOptionId(int|array<int> $option_id) Return ChildOptionFile objects filtered by the option_id column
 * @method     ChildOptionFile[]|Collection findByOriginalName(string|array<string> $original_name) Return ChildOptionFile objects filtered by the original_name column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findByOriginalName(string|array<string> $original_name) Return ChildOptionFile objects filtered by the original_name column
 * @method     ChildOptionFile[]|Collection findByStoredName(string|array<string> $stored_name) Return ChildOptionFile objects filtered by the stored_name column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findByStoredName(string|array<string> $stored_name) Return ChildOptionFile objects filtered by the stored_name column
 * @method     ChildOptionFile[]|Collection findByMimeType(string|array<string> $mime_type) Return ChildOptionFile objects filtered by the mime_type column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findByMimeType(string|array<string> $mime_type) Return ChildOptionFile objects filtered by the mime_type column
 * @method     ChildOptionFile[]|Collection findBySize(int|array<int> $size) Return ChildOptionFile objects filtered by the size column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findBySize(int|array<int> $size) Return ChildOptionFile objects filtered by the size column
 * @method     ChildOptionFile[]|Collection findBySender(string|array<string> $sender) Return ChildOptionFile objects filtered by the sender column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findBySender(string|array<string> $sender) Return ChildOptionFile objects filtered by the sender column
 * @method     ChildOptionFile[]|Collection findByCreatedAt(string|array<string> $created_at) Return ChildOptionFile objects filtered by the created_at column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findByCreatedAt(string|array<string> $created_at) Return ChildOptionFile objects filtered by the created_at column
 * @method     ChildOptionFile[]|Collection findByUpdatedAt(string|array<string> $updated_at) Return ChildOptionFile objects filtered by the updated_at column
 * @psalm-method Collection&\Traversable<ChildOptionFile> findByUpdatedAt(string|array<string> $updated_at) Return ChildOptionFile objects filtered by the updated_at column
 *
 * @method     ChildOptionFile[]|\Propel\Runtime\Util\PropelModelPager paginate($page = 1, $maxPerPage = 10, ?ConnectionInterface $con = null) Issue a SELECT query based on the current ModelCriteria and uses a page and a maximum number of results per page to compute an offset and a limit
 * @psalm-method \Propel\Runtime\Util\PropelModelPager&\Traversable<ChildOptionFile> paginate($page = 1, $maxPerPage = 10, ?ConnectionInterface $con = null) Issue a SELECT query based on the current ModelCriteria and uses a page and a maximum number of results per page to compute an offset and a limit
 */
abstract class OptionFileQuery extends ModelCriteria
{
    protected $entityNotFoundExceptionClass = '\\Propel\\Runtime\\Exception\\EntityNotFoundException';

    /**
     * Initializes internal state of \Option\Model\Base\OptionFileQuery object.
     *
     * @param string $dbName The database name
     * @param string $modelName The phpName of a model, e.g. 'Book'
     * @param string $modelAlias The alias for the model in this query, e.g. 'b'
     */
    public function __construct($dbName = 'TheliaMain', $modelName = '\\Option\\Model\\OptionFile', ?string $modelAlias = null)
    {
        parent::__construct($dbName, $modelName, $modelAlias);
    }

    /**
     * Returns a new ChildOptionFileQuery object.
     *
     * @param string $modelAlias The alias of a model in the query
     * @param Criteria $criteria Optional Criteria to build the query from
     *
     * @return ChildOptionFileQuery
     */
    public static function create(?string $modelAlias = null, ?Criteria $criteria = null): Criteria
    {
        if ($criteria instanceof ChildOptionFileQuery) {
            return $criteria;
        }
        $query = new ChildOptionFileQuery();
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
     * @return ChildOptionFile|array|mixed the result, formatted by the current formatter
     */
    public function findPk($key, ?ConnectionInterface $con = null)
    {
        if ($key === null) {
            return null;
        }

        if ($con === null) {
            $con = Propel::getServiceContainer()->getReadConnection(OptionFileTableMap::DATABASE_NAME);
        }

        $this->basePreSelect($con);

        if (
            $this->formatter || $this->modelAlias || $this->with || $this->select
            || $this->selectColumns || $this->asColumns || $this->selectModifiers
            || $this->map || $this->having || $this->joins
        ) {
            return $this->findPkComplex($key, $con);
        }

        if ((null !== ($obj = OptionFileTableMap::getInstanceFromPool(null === $key || is_scalar($key) || is_callable([$key, '__toString']) ? (string) $key : $key)))) {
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
     * @return ChildOptionFile A model object, or null if the key is not found
     */
    protected function findPkSimple($key, ConnectionInterface $con)
    {
        $sql = 'SELECT `id`, `token`, `option_id`, `original_name`, `stored_name`, `mime_type`, `size`, `sender`, `created_at`, `updated_at` FROM `option_file` WHERE `id` = :p0';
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
            /** @var ChildOptionFile $obj */
            $obj = new ChildOptionFile();
            $obj->hydrate($row);
            OptionFileTableMap::addInstanceToPool($obj, null === $key || is_scalar($key) || is_callable([$key, '__toString']) ? (string) $key : $key);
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
     * @return ChildOptionFile|array|mixed the result, formatted by the current formatter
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

        $this->addUsingAlias(OptionFileTableMap::COL_ID, $key, Criteria::EQUAL);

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

        $this->addUsingAlias(OptionFileTableMap::COL_ID, $keys, Criteria::IN);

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
                $this->addUsingAlias(OptionFileTableMap::COL_ID, $id['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($id['max'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_ID, $id['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_ID, $id, $comparison);

        return $this;
    }

    /**
     * Filter the query on the token column
     *
     * Example usage:
     * <code>
     * $query->filterByToken('fooValue');   // WHERE token = 'fooValue'
     * $query->filterByToken('%fooValue%', Criteria::LIKE); // WHERE token LIKE '%fooValue%'
     * $query->filterByToken(['foo', 'bar']); // WHERE token IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $token The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByToken($token = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($token)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_TOKEN, $token, $comparison);

        return $this;
    }

    /**
     * Filter the query on the option_id column
     *
     * Example usage:
     * <code>
     * $query->filterByOptionId(1234); // WHERE option_id = 1234
     * $query->filterByOptionId(array(12, 34)); // WHERE option_id IN (12, 34)
     * $query->filterByOptionId(array('min' => 12)); // WHERE option_id > 12
     * </code>
     *
     * @see       filterByOptionProduct()
     *
     * @param mixed $optionId The value to use as filter.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByOptionId($optionId = null, ?string $comparison = null)
    {
        if (is_array($optionId)) {
            $useMinMax = false;
            if (isset($optionId['min'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_OPTION_ID, $optionId['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($optionId['max'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_OPTION_ID, $optionId['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_OPTION_ID, $optionId, $comparison);

        return $this;
    }

    /**
     * Filter the query on the original_name column
     *
     * Example usage:
     * <code>
     * $query->filterByOriginalName('fooValue');   // WHERE original_name = 'fooValue'
     * $query->filterByOriginalName('%fooValue%', Criteria::LIKE); // WHERE original_name LIKE '%fooValue%'
     * $query->filterByOriginalName(['foo', 'bar']); // WHERE original_name IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $originalName The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByOriginalName($originalName = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($originalName)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_ORIGINAL_NAME, $originalName, $comparison);

        return $this;
    }

    /**
     * Filter the query on the stored_name column
     *
     * Example usage:
     * <code>
     * $query->filterByStoredName('fooValue');   // WHERE stored_name = 'fooValue'
     * $query->filterByStoredName('%fooValue%', Criteria::LIKE); // WHERE stored_name LIKE '%fooValue%'
     * $query->filterByStoredName(['foo', 'bar']); // WHERE stored_name IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $storedName The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByStoredName($storedName = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($storedName)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_STORED_NAME, $storedName, $comparison);

        return $this;
    }

    /**
     * Filter the query on the mime_type column
     *
     * Example usage:
     * <code>
     * $query->filterByMimeType('fooValue');   // WHERE mime_type = 'fooValue'
     * $query->filterByMimeType('%fooValue%', Criteria::LIKE); // WHERE mime_type LIKE '%fooValue%'
     * $query->filterByMimeType(['foo', 'bar']); // WHERE mime_type IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $mimeType The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByMimeType($mimeType = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($mimeType)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_MIME_TYPE, $mimeType, $comparison);

        return $this;
    }

    /**
     * Filter the query on the size column
     *
     * Example usage:
     * <code>
     * $query->filterBySize(1234); // WHERE size = 1234
     * $query->filterBySize(array(12, 34)); // WHERE size IN (12, 34)
     * $query->filterBySize(array('min' => 12)); // WHERE size > 12
     * </code>
     *
     * @param mixed $size The value to use as filter.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterBySize($size = null, ?string $comparison = null)
    {
        if (is_array($size)) {
            $useMinMax = false;
            if (isset($size['min'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_SIZE, $size['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($size['max'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_SIZE, $size['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_SIZE, $size, $comparison);

        return $this;
    }

    /**
     * Filter the query on the sender column
     *
     * Example usage:
     * <code>
     * $query->filterBySender('fooValue');   // WHERE sender = 'fooValue'
     * $query->filterBySender('%fooValue%', Criteria::LIKE); // WHERE sender LIKE '%fooValue%'
     * $query->filterBySender(['foo', 'bar']); // WHERE sender IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $sender The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterBySender($sender = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($sender)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_SENDER, $sender, $comparison);

        return $this;
    }

    /**
     * Filter the query on the created_at column
     *
     * Example usage:
     * <code>
     * $query->filterByCreatedAt('2011-03-14'); // WHERE created_at = '2011-03-14'
     * $query->filterByCreatedAt('now'); // WHERE created_at = '2011-03-14'
     * $query->filterByCreatedAt(array('max' => 'yesterday')); // WHERE created_at > '2011-03-13'
     * </code>
     *
     * @param mixed $createdAt The value to use as filter.
     *              Values can be integers (unix timestamps), DateTime objects, or strings.
     *              Empty strings are treated as NULL.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByCreatedAt($createdAt = null, ?string $comparison = null)
    {
        if (is_array($createdAt)) {
            $useMinMax = false;
            if (isset($createdAt['min'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_CREATED_AT, $createdAt['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($createdAt['max'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_CREATED_AT, $createdAt['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_CREATED_AT, $createdAt, $comparison);

        return $this;
    }

    /**
     * Filter the query on the updated_at column
     *
     * Example usage:
     * <code>
     * $query->filterByUpdatedAt('2011-03-14'); // WHERE updated_at = '2011-03-14'
     * $query->filterByUpdatedAt('now'); // WHERE updated_at = '2011-03-14'
     * $query->filterByUpdatedAt(array('max' => 'yesterday')); // WHERE updated_at > '2011-03-13'
     * </code>
     *
     * @param mixed $updatedAt The value to use as filter.
     *              Values can be integers (unix timestamps), DateTime objects, or strings.
     *              Empty strings are treated as NULL.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByUpdatedAt($updatedAt = null, ?string $comparison = null)
    {
        if (is_array($updatedAt)) {
            $useMinMax = false;
            if (isset($updatedAt['min'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_UPDATED_AT, $updatedAt['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($updatedAt['max'])) {
                $this->addUsingAlias(OptionFileTableMap::COL_UPDATED_AT, $updatedAt['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionFileTableMap::COL_UPDATED_AT, $updatedAt, $comparison);

        return $this;
    }

    /**
     * Filter the query by a related \Option\Model\OptionProduct object
     *
     * @param \Option\Model\OptionProduct|ObjectCollection $optionProduct The related object(s) to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @throws \Propel\Runtime\Exception\PropelException
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByOptionProduct($optionProduct, ?string $comparison = null)
    {
        if ($optionProduct instanceof \Option\Model\OptionProduct) {
            return $this
                ->addUsingAlias(OptionFileTableMap::COL_OPTION_ID, $optionProduct->getId(), $comparison);
        } elseif ($optionProduct instanceof ObjectCollection) {
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }

            $this
                ->addUsingAlias(OptionFileTableMap::COL_OPTION_ID, $optionProduct->toKeyValue('PrimaryKey', 'Id'), $comparison);

            return $this;
        } else {
            throw new PropelException('filterByOptionProduct() only accepts arguments of type \Option\Model\OptionProduct or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the OptionProduct relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinOptionProduct(?string $relationAlias = null, ?string $joinType = Criteria::LEFT_JOIN)
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('OptionProduct');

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
            $this->addJoinObject($join, 'OptionProduct');
        }

        return $this;
    }

    /**
     * Use the OptionProduct relation OptionProduct object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Option\Model\OptionProductQuery A secondary query class using the current class as primary query
     */
    public function useOptionProductQuery(?string $relationAlias = null, string $joinType = Criteria::LEFT_JOIN)
    {
        return $this
            ->joinOptionProduct($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'OptionProduct', '\Option\Model\OptionProductQuery');
    }

    /**
     * Use the OptionProduct relation OptionProduct object
     *
     * @param callable(\Option\Model\OptionProductQuery):\Option\Model\OptionProductQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withOptionProductQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = Criteria::LEFT_JOIN
    ) {
        $relatedQuery = $this->useOptionProductQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to OptionProduct table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Option\Model\OptionProductQuery The inner query object of the EXISTS statement
     */
    public function useOptionProductExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Option\Model\OptionProductQuery */
        $q = $this->useExistsQuery('OptionProduct', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to OptionProduct table for a NOT EXISTS query.
     *
     * @see useOptionProductExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionProductQuery The inner query object of the NOT EXISTS statement
     */
    public function useOptionProductNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionProductQuery */
        $q = $this->useExistsQuery('OptionProduct', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to OptionProduct table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Option\Model\OptionProductQuery The inner query object of the IN statement
     */
    public function useInOptionProductQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Option\Model\OptionProductQuery */
        $q = $this->useInQuery('OptionProduct', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to OptionProduct table for a NOT IN query.
     *
     * @see useOptionProductInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionProductQuery The inner query object of the NOT IN statement
     */
    public function useNotInOptionProductQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionProductQuery */
        $q = $this->useInQuery('OptionProduct', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Filter the query by a related \Option\Model\OptionCartItemOrderProduct object
     *
     * @param \Option\Model\OptionCartItemOrderProduct|ObjectCollection $optionCartItemOrderProduct the related object to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByOptionCartItemOrderProduct($optionCartItemOrderProduct, ?string $comparison = null)
    {
        if ($optionCartItemOrderProduct instanceof \Option\Model\OptionCartItemOrderProduct) {
            $this
                ->addUsingAlias(OptionFileTableMap::COL_ID, $optionCartItemOrderProduct->getOptionFileId(), $comparison);

            return $this;
        } elseif ($optionCartItemOrderProduct instanceof ObjectCollection) {
            $this
                ->useOptionCartItemOrderProductQuery()
                ->filterByPrimaryKeys($optionCartItemOrderProduct->getPrimaryKeys())
                ->endUse();

            return $this;
        } else {
            throw new PropelException('filterByOptionCartItemOrderProduct() only accepts arguments of type \Option\Model\OptionCartItemOrderProduct or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the OptionCartItemOrderProduct relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinOptionCartItemOrderProduct(?string $relationAlias = null, ?string $joinType = Criteria::LEFT_JOIN)
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('OptionCartItemOrderProduct');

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
            $this->addJoinObject($join, 'OptionCartItemOrderProduct');
        }

        return $this;
    }

    /**
     * Use the OptionCartItemOrderProduct relation OptionCartItemOrderProduct object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Option\Model\OptionCartItemOrderProductQuery A secondary query class using the current class as primary query
     */
    public function useOptionCartItemOrderProductQuery(?string $relationAlias = null, string $joinType = Criteria::LEFT_JOIN)
    {
        return $this
            ->joinOptionCartItemOrderProduct($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'OptionCartItemOrderProduct', '\Option\Model\OptionCartItemOrderProductQuery');
    }

    /**
     * Use the OptionCartItemOrderProduct relation OptionCartItemOrderProduct object
     *
     * @param callable(\Option\Model\OptionCartItemOrderProductQuery):\Option\Model\OptionCartItemOrderProductQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withOptionCartItemOrderProductQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = Criteria::LEFT_JOIN
    ) {
        $relatedQuery = $this->useOptionCartItemOrderProductQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to OptionCartItemOrderProduct table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Option\Model\OptionCartItemOrderProductQuery The inner query object of the EXISTS statement
     */
    public function useOptionCartItemOrderProductExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Option\Model\OptionCartItemOrderProductQuery */
        $q = $this->useExistsQuery('OptionCartItemOrderProduct', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to OptionCartItemOrderProduct table for a NOT EXISTS query.
     *
     * @see useOptionCartItemOrderProductExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionCartItemOrderProductQuery The inner query object of the NOT EXISTS statement
     */
    public function useOptionCartItemOrderProductNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionCartItemOrderProductQuery */
        $q = $this->useExistsQuery('OptionCartItemOrderProduct', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to OptionCartItemOrderProduct table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Option\Model\OptionCartItemOrderProductQuery The inner query object of the IN statement
     */
    public function useInOptionCartItemOrderProductQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Option\Model\OptionCartItemOrderProductQuery */
        $q = $this->useInQuery('OptionCartItemOrderProduct', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to OptionCartItemOrderProduct table for a NOT IN query.
     *
     * @see useOptionCartItemOrderProductInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionCartItemOrderProductQuery The inner query object of the NOT IN statement
     */
    public function useNotInOptionCartItemOrderProductQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionCartItemOrderProductQuery */
        $q = $this->useInQuery('OptionCartItemOrderProduct', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Exclude object from result
     *
     * @param ChildOptionFile $optionFile Object to remove from the list of results
     *
     * @return $this The current query, for fluid interface
     */
    public function prune($optionFile = null)
    {
        if ($optionFile) {
            $this->addUsingAlias(OptionFileTableMap::COL_ID, $optionFile->getId(), Criteria::NOT_EQUAL);
        }

        return $this;
    }

    /**
     * Deletes all rows from the option_file table.
     *
     * @param ConnectionInterface $con the connection to use
     * @return int The number of affected rows (if supported by underlying database driver).
     */
    public function doDeleteAll(?ConnectionInterface $con = null): int
    {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionFileTableMap::DATABASE_NAME);
        }

        // use transaction because $criteria could contain info
        // for more than one table or we could emulating ON DELETE CASCADE, etc.
        return $con->transaction(function () use ($con) {
            $affectedRows = 0; // initialize var to track total num of affected rows
            $affectedRows += parent::doDeleteAll($con);
            // Because this db requires some delete cascade/set null emulation, we have to
            // clear the cached instance *after* the emulation has happened (since
            // instances get re-added by the select statement contained therein).
            OptionFileTableMap::clearInstancePool();
            OptionFileTableMap::clearRelatedInstancePool();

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
            $con = Propel::getServiceContainer()->getWriteConnection(OptionFileTableMap::DATABASE_NAME);
        }

        $criteria = $this;

        // Set the correct dbName
        $criteria->setDbName(OptionFileTableMap::DATABASE_NAME);

        // use transaction because $criteria could contain info
        // for more than one table or we could emulating ON DELETE CASCADE, etc.
        return $con->transaction(function () use ($con, $criteria) {
            $affectedRows = 0; // initialize var to track total num of affected rows

            OptionFileTableMap::removeInstanceFromPool($criteria);

            $affectedRows += ModelCriteria::delete($con);
            OptionFileTableMap::clearRelatedInstancePool();

            return $affectedRows;
        });
    }

    // timestampable behavior

    /**
     * Filter by the latest updated
     *
     * @param int $nbDays Maximum age of the latest update in days
     *
     * @return $this The current query, for fluid interface
     */
    public function recentlyUpdated($nbDays = 7)
    {
        $this->addUsingAlias(OptionFileTableMap::COL_UPDATED_AT, time() - $nbDays * 24 * 60 * 60, Criteria::GREATER_EQUAL);

        return $this;
    }

    /**
     * Order by update date desc
     *
     * @return $this The current query, for fluid interface
     */
    public function lastUpdatedFirst()
    {
        $this->addDescendingOrderByColumn(OptionFileTableMap::COL_UPDATED_AT);

        return $this;
    }

    /**
     * Order by update date asc
     *
     * @return $this The current query, for fluid interface
     */
    public function firstUpdatedFirst()
    {
        $this->addAscendingOrderByColumn(OptionFileTableMap::COL_UPDATED_AT);

        return $this;
    }

    /**
     * Order by create date desc
     *
     * @return $this The current query, for fluid interface
     */
    public function lastCreatedFirst()
    {
        $this->addDescendingOrderByColumn(OptionFileTableMap::COL_CREATED_AT);

        return $this;
    }

    /**
     * Filter by the latest created
     *
     * @param int $nbDays Maximum age of in days
     *
     * @return $this The current query, for fluid interface
     */
    public function recentlyCreated($nbDays = 7)
    {
        $this->addUsingAlias(OptionFileTableMap::COL_CREATED_AT, time() - $nbDays * 24 * 60 * 60, Criteria::GREATER_EQUAL);

        return $this;
    }

    /**
     * Order by create date asc
     *
     * @return $this The current query, for fluid interface
     */
    public function firstCreatedFirst()
    {
        $this->addAscendingOrderByColumn(OptionFileTableMap::COL_CREATED_AT);

        return $this;
    }

}
