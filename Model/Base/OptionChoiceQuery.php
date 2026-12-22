<?php

namespace Option\Model\Base;

use \Exception;
use \PDO;
use Option\Model\OptionChoice as ChildOptionChoice;
use Option\Model\OptionChoiceI18nQuery as ChildOptionChoiceI18nQuery;
use Option\Model\OptionChoiceQuery as ChildOptionChoiceQuery;
use Option\Model\Map\OptionChoiceTableMap;
use Propel\Runtime\Propel;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\ActiveQuery\ModelCriteria;
use Propel\Runtime\ActiveQuery\ModelJoin;
use Propel\Runtime\Collection\Collection;
use Propel\Runtime\Collection\ObjectCollection;
use Propel\Runtime\Connection\ConnectionInterface;
use Propel\Runtime\Exception\PropelException;

/**
 * Base class that represents a query for the `option_choice` table.
 *
 * @method     ChildOptionChoiceQuery orderById($order = Criteria::ASC) Order by the id column
 * @method     ChildOptionChoiceQuery orderByOptionId($order = Criteria::ASC) Order by the option_id column
 * @method     ChildOptionChoiceQuery orderBySurcharge($order = Criteria::ASC) Order by the surcharge column
 * @method     ChildOptionChoiceQuery orderByPosition($order = Criteria::ASC) Order by the position column
 *
 * @method     ChildOptionChoiceQuery groupById() Group by the id column
 * @method     ChildOptionChoiceQuery groupByOptionId() Group by the option_id column
 * @method     ChildOptionChoiceQuery groupBySurcharge() Group by the surcharge column
 * @method     ChildOptionChoiceQuery groupByPosition() Group by the position column
 *
 * @method     ChildOptionChoiceQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     ChildOptionChoiceQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     ChildOptionChoiceQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     ChildOptionChoiceQuery leftJoinWith($relation) Adds a LEFT JOIN clause and with to the query
 * @method     ChildOptionChoiceQuery rightJoinWith($relation) Adds a RIGHT JOIN clause and with to the query
 * @method     ChildOptionChoiceQuery innerJoinWith($relation) Adds a INNER JOIN clause and with to the query
 *
 * @method     ChildOptionChoiceQuery leftJoinOptionProduct($relationAlias = null) Adds a LEFT JOIN clause to the query using the OptionProduct relation
 * @method     ChildOptionChoiceQuery rightJoinOptionProduct($relationAlias = null) Adds a RIGHT JOIN clause to the query using the OptionProduct relation
 * @method     ChildOptionChoiceQuery innerJoinOptionProduct($relationAlias = null) Adds a INNER JOIN clause to the query using the OptionProduct relation
 *
 * @method     ChildOptionChoiceQuery joinWithOptionProduct($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the OptionProduct relation
 *
 * @method     ChildOptionChoiceQuery leftJoinWithOptionProduct() Adds a LEFT JOIN clause and with to the query using the OptionProduct relation
 * @method     ChildOptionChoiceQuery rightJoinWithOptionProduct() Adds a RIGHT JOIN clause and with to the query using the OptionProduct relation
 * @method     ChildOptionChoiceQuery innerJoinWithOptionProduct() Adds a INNER JOIN clause and with to the query using the OptionProduct relation
 *
 * @method     ChildOptionChoiceQuery leftJoinOptionChoiceI18n($relationAlias = null) Adds a LEFT JOIN clause to the query using the OptionChoiceI18n relation
 * @method     ChildOptionChoiceQuery rightJoinOptionChoiceI18n($relationAlias = null) Adds a RIGHT JOIN clause to the query using the OptionChoiceI18n relation
 * @method     ChildOptionChoiceQuery innerJoinOptionChoiceI18n($relationAlias = null) Adds a INNER JOIN clause to the query using the OptionChoiceI18n relation
 *
 * @method     ChildOptionChoiceQuery joinWithOptionChoiceI18n($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the OptionChoiceI18n relation
 *
 * @method     ChildOptionChoiceQuery leftJoinWithOptionChoiceI18n() Adds a LEFT JOIN clause and with to the query using the OptionChoiceI18n relation
 * @method     ChildOptionChoiceQuery rightJoinWithOptionChoiceI18n() Adds a RIGHT JOIN clause and with to the query using the OptionChoiceI18n relation
 * @method     ChildOptionChoiceQuery innerJoinWithOptionChoiceI18n() Adds a INNER JOIN clause and with to the query using the OptionChoiceI18n relation
 *
 * @method     \Option\Model\OptionProductQuery|\Option\Model\OptionChoiceI18nQuery endUse() Finalizes a secondary criteria and merges it with its primary Criteria
 *
 * @method     ChildOptionChoice|null findOne(?ConnectionInterface $con = null) Return the first ChildOptionChoice matching the query
 * @method     ChildOptionChoice findOneOrCreate(?ConnectionInterface $con = null) Return the first ChildOptionChoice matching the query, or a new ChildOptionChoice object populated from the query conditions when no match is found
 *
 * @method     ChildOptionChoice|null findOneById(int $id) Return the first ChildOptionChoice filtered by the id column
 * @method     ChildOptionChoice|null findOneByOptionId(int $option_id) Return the first ChildOptionChoice filtered by the option_id column
 * @method     ChildOptionChoice|null findOneBySurcharge(string $surcharge) Return the first ChildOptionChoice filtered by the surcharge column
 * @method     ChildOptionChoice|null findOneByPosition(int $position) Return the first ChildOptionChoice filtered by the position column
 *
 * @method     ChildOptionChoice requirePk($key, ?ConnectionInterface $con = null) Return the ChildOptionChoice by primary key and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionChoice requireOne(?ConnectionInterface $con = null) Return the first ChildOptionChoice matching the query and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 *
 * @method     ChildOptionChoice requireOneById(int $id) Return the first ChildOptionChoice filtered by the id column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionChoice requireOneByOptionId(int $option_id) Return the first ChildOptionChoice filtered by the option_id column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionChoice requireOneBySurcharge(string $surcharge) Return the first ChildOptionChoice filtered by the surcharge column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionChoice requireOneByPosition(int $position) Return the first ChildOptionChoice filtered by the position column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 *
 * @method     ChildOptionChoice[]|Collection find(?ConnectionInterface $con = null) Return ChildOptionChoice objects based on current ModelCriteria
 * @psalm-method Collection&\Traversable<ChildOptionChoice> find(?ConnectionInterface $con = null) Return ChildOptionChoice objects based on current ModelCriteria
 *
 * @method     ChildOptionChoice[]|Collection findById(int|array<int> $id) Return ChildOptionChoice objects filtered by the id column
 * @psalm-method Collection&\Traversable<ChildOptionChoice> findById(int|array<int> $id) Return ChildOptionChoice objects filtered by the id column
 * @method     ChildOptionChoice[]|Collection findByOptionId(int|array<int> $option_id) Return ChildOptionChoice objects filtered by the option_id column
 * @psalm-method Collection&\Traversable<ChildOptionChoice> findByOptionId(int|array<int> $option_id) Return ChildOptionChoice objects filtered by the option_id column
 * @method     ChildOptionChoice[]|Collection findBySurcharge(string|array<string> $surcharge) Return ChildOptionChoice objects filtered by the surcharge column
 * @psalm-method Collection&\Traversable<ChildOptionChoice> findBySurcharge(string|array<string> $surcharge) Return ChildOptionChoice objects filtered by the surcharge column
 * @method     ChildOptionChoice[]|Collection findByPosition(int|array<int> $position) Return ChildOptionChoice objects filtered by the position column
 * @psalm-method Collection&\Traversable<ChildOptionChoice> findByPosition(int|array<int> $position) Return ChildOptionChoice objects filtered by the position column
 *
 * @method     ChildOptionChoice[]|\Propel\Runtime\Util\PropelModelPager paginate($page = 1, $maxPerPage = 10, ?ConnectionInterface $con = null) Issue a SELECT query based on the current ModelCriteria and uses a page and a maximum number of results per page to compute an offset and a limit
 * @psalm-method \Propel\Runtime\Util\PropelModelPager&\Traversable<ChildOptionChoice> paginate($page = 1, $maxPerPage = 10, ?ConnectionInterface $con = null) Issue a SELECT query based on the current ModelCriteria and uses a page and a maximum number of results per page to compute an offset and a limit
 */
abstract class OptionChoiceQuery extends ModelCriteria
{
    protected $entityNotFoundExceptionClass = '\\Propel\\Runtime\\Exception\\EntityNotFoundException';

    /**
     * Initializes internal state of \Option\Model\Base\OptionChoiceQuery object.
     *
     * @param string $dbName The database name
     * @param string $modelName The phpName of a model, e.g. 'Book'
     * @param string $modelAlias The alias for the model in this query, e.g. 'b'
     */
    public function __construct($dbName = 'TheliaMain', $modelName = '\\Option\\Model\\OptionChoice', ?string $modelAlias = null)
    {
        parent::__construct($dbName, $modelName, $modelAlias);
    }

    /**
     * Returns a new ChildOptionChoiceQuery object.
     *
     * @param string $modelAlias The alias of a model in the query
     * @param Criteria $criteria Optional Criteria to build the query from
     *
     * @return ChildOptionChoiceQuery
     */
    public static function create(?string $modelAlias = null, ?Criteria $criteria = null): Criteria
    {
        if ($criteria instanceof ChildOptionChoiceQuery) {
            return $criteria;
        }
        $query = new ChildOptionChoiceQuery();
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
     * @return ChildOptionChoice|array|mixed the result, formatted by the current formatter
     */
    public function findPk($key, ?ConnectionInterface $con = null)
    {
        if ($key === null) {
            return null;
        }

        if ($con === null) {
            $con = Propel::getServiceContainer()->getReadConnection(OptionChoiceTableMap::DATABASE_NAME);
        }

        $this->basePreSelect($con);

        if (
            $this->formatter || $this->modelAlias || $this->with || $this->select
            || $this->selectColumns || $this->asColumns || $this->selectModifiers
            || $this->map || $this->having || $this->joins
        ) {
            return $this->findPkComplex($key, $con);
        }

        if ((null !== ($obj = OptionChoiceTableMap::getInstanceFromPool(null === $key || is_scalar($key) || is_callable([$key, '__toString']) ? (string) $key : $key)))) {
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
     * @return ChildOptionChoice A model object, or null if the key is not found
     */
    protected function findPkSimple($key, ConnectionInterface $con)
    {
        $sql = 'SELECT `id`, `option_id`, `surcharge`, `position` FROM `option_choice` WHERE `id` = :p0';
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
            /** @var ChildOptionChoice $obj */
            $obj = new ChildOptionChoice();
            $obj->hydrate($row);
            OptionChoiceTableMap::addInstanceToPool($obj, null === $key || is_scalar($key) || is_callable([$key, '__toString']) ? (string) $key : $key);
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
     * @return ChildOptionChoice|array|mixed the result, formatted by the current formatter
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

        $this->addUsingAlias(OptionChoiceTableMap::COL_ID, $key, Criteria::EQUAL);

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

        $this->addUsingAlias(OptionChoiceTableMap::COL_ID, $keys, Criteria::IN);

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
                $this->addUsingAlias(OptionChoiceTableMap::COL_ID, $id['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($id['max'])) {
                $this->addUsingAlias(OptionChoiceTableMap::COL_ID, $id['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionChoiceTableMap::COL_ID, $id, $comparison);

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
                $this->addUsingAlias(OptionChoiceTableMap::COL_OPTION_ID, $optionId['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($optionId['max'])) {
                $this->addUsingAlias(OptionChoiceTableMap::COL_OPTION_ID, $optionId['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionChoiceTableMap::COL_OPTION_ID, $optionId, $comparison);

        return $this;
    }

    /**
     * Filter the query on the surcharge column
     *
     * Example usage:
     * <code>
     * $query->filterBySurcharge(1234); // WHERE surcharge = 1234
     * $query->filterBySurcharge(array(12, 34)); // WHERE surcharge IN (12, 34)
     * $query->filterBySurcharge(array('min' => 12)); // WHERE surcharge > 12
     * </code>
     *
     * @param mixed $surcharge The value to use as filter.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterBySurcharge($surcharge = null, ?string $comparison = null)
    {
        if (is_array($surcharge)) {
            $useMinMax = false;
            if (isset($surcharge['min'])) {
                $this->addUsingAlias(OptionChoiceTableMap::COL_SURCHARGE, $surcharge['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($surcharge['max'])) {
                $this->addUsingAlias(OptionChoiceTableMap::COL_SURCHARGE, $surcharge['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionChoiceTableMap::COL_SURCHARGE, $surcharge, $comparison);

        return $this;
    }

    /**
     * Filter the query on the position column
     *
     * Example usage:
     * <code>
     * $query->filterByPosition(1234); // WHERE position = 1234
     * $query->filterByPosition(array(12, 34)); // WHERE position IN (12, 34)
     * $query->filterByPosition(array('min' => 12)); // WHERE position > 12
     * </code>
     *
     * @param mixed $position The value to use as filter.
     *              Use scalar values for equality.
     *              Use array values for in_array() equivalent.
     *              Use associative array('min' => $minValue, 'max' => $maxValue) for intervals.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByPosition($position = null, ?string $comparison = null)
    {
        if (is_array($position)) {
            $useMinMax = false;
            if (isset($position['min'])) {
                $this->addUsingAlias(OptionChoiceTableMap::COL_POSITION, $position['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($position['max'])) {
                $this->addUsingAlias(OptionChoiceTableMap::COL_POSITION, $position['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionChoiceTableMap::COL_POSITION, $position, $comparison);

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
                ->addUsingAlias(OptionChoiceTableMap::COL_OPTION_ID, $optionProduct->getId(), $comparison);
        } elseif ($optionProduct instanceof ObjectCollection) {
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }

            $this
                ->addUsingAlias(OptionChoiceTableMap::COL_OPTION_ID, $optionProduct->toKeyValue('PrimaryKey', 'Id'), $comparison);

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
    public function joinOptionProduct(?string $relationAlias = null, ?string $joinType = Criteria::INNER_JOIN)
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
    public function useOptionProductQuery(?string $relationAlias = null, string $joinType = Criteria::INNER_JOIN)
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
        ?string $joinType = Criteria::INNER_JOIN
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
     * Filter the query by a related \Option\Model\OptionChoiceI18n object
     *
     * @param \Option\Model\OptionChoiceI18n|ObjectCollection $optionChoiceI18n the related object to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByOptionChoiceI18n($optionChoiceI18n, ?string $comparison = null)
    {
        if ($optionChoiceI18n instanceof \Option\Model\OptionChoiceI18n) {
            $this
                ->addUsingAlias(OptionChoiceTableMap::COL_ID, $optionChoiceI18n->getId(), $comparison);

            return $this;
        } elseif ($optionChoiceI18n instanceof ObjectCollection) {
            $this
                ->useOptionChoiceI18nQuery()
                ->filterByPrimaryKeys($optionChoiceI18n->getPrimaryKeys())
                ->endUse();

            return $this;
        } else {
            throw new PropelException('filterByOptionChoiceI18n() only accepts arguments of type \Option\Model\OptionChoiceI18n or Collection');
        }
    }

    /**
     * Adds a JOIN clause to the query using the OptionChoiceI18n relation
     *
     * @param string|null $relationAlias Optional alias for the relation
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this The current query, for fluid interface
     */
    public function joinOptionChoiceI18n(?string $relationAlias = null, ?string $joinType = 'LEFT JOIN')
    {
        $tableMap = $this->getTableMap();
        $relationMap = $tableMap->getRelation('OptionChoiceI18n');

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
            $this->addJoinObject($join, 'OptionChoiceI18n');
        }

        return $this;
    }

    /**
     * Use the OptionChoiceI18n relation OptionChoiceI18n object
     *
     * @see useQuery()
     *
     * @param string $relationAlias optional alias for the relation,
     *                                   to be used as main alias in the secondary query
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return \Option\Model\OptionChoiceI18nQuery A secondary query class using the current class as primary query
     */
    public function useOptionChoiceI18nQuery(?string $relationAlias = null, string $joinType = 'LEFT JOIN')
    {
        return $this
            ->joinOptionChoiceI18n($relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'OptionChoiceI18n', '\Option\Model\OptionChoiceI18nQuery');
    }

    /**
     * Use the OptionChoiceI18n relation OptionChoiceI18n object
     *
     * @param callable(\Option\Model\OptionChoiceI18nQuery):\Option\Model\OptionChoiceI18nQuery $callable A function working on the related query
     *
     * @param string|null $relationAlias optional alias for the relation
     *
     * @param string|null $joinType Accepted values are null, 'left join', 'right join', 'inner join'
     *
     * @return $this
     */
    public function withOptionChoiceI18nQuery(
        callable $callable,
        ?string $relationAlias = null,
        ?string $joinType = 'LEFT JOIN'
    ) {
        $relatedQuery = $this->useOptionChoiceI18nQuery(
            $relationAlias,
            $joinType
        );
        $callable($relatedQuery);
        $relatedQuery->endUse();

        return $this;
    }

    /**
     * Use the relation to OptionChoiceI18n table for an EXISTS query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     * @param string $typeOfExists Either ExistsQueryCriterion::TYPE_EXISTS or ExistsQueryCriterion::TYPE_NOT_EXISTS
     *
     * @return \Option\Model\OptionChoiceI18nQuery The inner query object of the EXISTS statement
     */
    public function useOptionChoiceI18nExistsQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfExists = 'EXISTS')
    {
        /** @var $q \Option\Model\OptionChoiceI18nQuery */
        $q = $this->useExistsQuery('OptionChoiceI18n', $modelAlias, $queryClass, $typeOfExists);
        return $q;
    }

    /**
     * Use the relation to OptionChoiceI18n table for a NOT EXISTS query.
     *
     * @see useOptionChoiceI18nExistsQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the exists query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionChoiceI18nQuery The inner query object of the NOT EXISTS statement
     */
    public function useOptionChoiceI18nNotExistsQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionChoiceI18nQuery */
        $q = $this->useExistsQuery('OptionChoiceI18n', $modelAlias, $queryClass, 'NOT EXISTS');
        return $q;
    }

    /**
     * Use the relation to OptionChoiceI18n table for an IN query.
     *
     * @see \Propel\Runtime\ActiveQuery\ModelCriteria::useInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the IN query, like ExtendedBookQuery::class
     * @param string $typeOfIn Criteria::IN or Criteria::NOT_IN
     *
     * @return \Option\Model\OptionChoiceI18nQuery The inner query object of the IN statement
     */
    public function useInOptionChoiceI18nQuery(?string $modelAlias = null, ?string $queryClass = null, string $typeOfIn = 'IN')
    {
        /** @var $q \Option\Model\OptionChoiceI18nQuery */
        $q = $this->useInQuery('OptionChoiceI18n', $modelAlias, $queryClass, $typeOfIn);
        return $q;
    }

    /**
     * Use the relation to OptionChoiceI18n table for a NOT IN query.
     *
     * @see useOptionChoiceI18nInQuery()
     *
     * @param string|null $modelAlias sets an alias for the nested query
     * @param string|null $queryClass Allows to use a custom query class for the NOT IN query, like ExtendedBookQuery::class
     *
     * @return \Option\Model\OptionChoiceI18nQuery The inner query object of the NOT IN statement
     */
    public function useNotInOptionChoiceI18nQuery(?string $modelAlias = null, ?string $queryClass = null)
    {
        /** @var $q \Option\Model\OptionChoiceI18nQuery */
        $q = $this->useInQuery('OptionChoiceI18n', $modelAlias, $queryClass, 'NOT IN');
        return $q;
    }

    /**
     * Exclude object from result
     *
     * @param ChildOptionChoice $optionChoice Object to remove from the list of results
     *
     * @return $this The current query, for fluid interface
     */
    public function prune($optionChoice = null)
    {
        if ($optionChoice) {
            $this->addUsingAlias(OptionChoiceTableMap::COL_ID, $optionChoice->getId(), Criteria::NOT_EQUAL);
        }

        return $this;
    }

    /**
     * Deletes all rows from the option_choice table.
     *
     * @param ConnectionInterface $con the connection to use
     * @return int The number of affected rows (if supported by underlying database driver).
     */
    public function doDeleteAll(?ConnectionInterface $con = null): int
    {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionChoiceTableMap::DATABASE_NAME);
        }

        // use transaction because $criteria could contain info
        // for more than one table or we could emulating ON DELETE CASCADE, etc.
        return $con->transaction(function () use ($con) {
            $affectedRows = 0; // initialize var to track total num of affected rows
            $affectedRows += parent::doDeleteAll($con);
            // Because this db requires some delete cascade/set null emulation, we have to
            // clear the cached instance *after* the emulation has happened (since
            // instances get re-added by the select statement contained therein).
            OptionChoiceTableMap::clearInstancePool();
            OptionChoiceTableMap::clearRelatedInstancePool();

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
            $con = Propel::getServiceContainer()->getWriteConnection(OptionChoiceTableMap::DATABASE_NAME);
        }

        $criteria = $this;

        // Set the correct dbName
        $criteria->setDbName(OptionChoiceTableMap::DATABASE_NAME);

        // use transaction because $criteria could contain info
        // for more than one table or we could emulating ON DELETE CASCADE, etc.
        return $con->transaction(function () use ($con, $criteria) {
            $affectedRows = 0; // initialize var to track total num of affected rows

            OptionChoiceTableMap::removeInstanceFromPool($criteria);

            $affectedRows += ModelCriteria::delete($con);
            OptionChoiceTableMap::clearRelatedInstancePool();

            return $affectedRows;
        });
    }

    // i18n behavior

    /**
     * Adds a JOIN clause to the query using the i18n relation
     *
     * @param string $locale Locale to use for the join condition, e.g. 'fr_FR'
     * @param string $relationAlias optional alias for the relation
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'. Defaults to left join.
     *
     * @return ChildOptionChoiceQuery The current query, for fluid interface
     */
    public function joinI18n($locale = 'en_US', $relationAlias = null, $joinType = Criteria::LEFT_JOIN)
    {
        $relationName = $relationAlias ? $relationAlias : 'OptionChoiceI18n';

        return $this
            ->joinOptionChoiceI18n($relationAlias, $joinType)
            ->addJoinCondition($relationName, $relationName . '.Locale = ?', $locale);
    }

    /**
     * Adds a JOIN clause to the query and hydrates the related I18n object.
     * Shortcut for $c->joinI18n($locale)->with()
     *
     * @param string $locale Locale to use for the join condition, e.g. 'fr_FR'
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'. Defaults to left join.
     *
     * @return $this The current query, for fluid interface
     */
    public function joinWithI18n($locale = 'en_US', $joinType = Criteria::LEFT_JOIN)
    {
        $this
            ->joinI18n($locale, null, $joinType)
            ->with('OptionChoiceI18n');
        $this->with['OptionChoiceI18n']->setIsWithOneToMany(false);

        return $this;
    }

    /**
     * Use the I18n relation query object
     *
     * @see       useQuery()
     *
     * @param string $locale Locale to use for the join condition, e.g. 'fr_FR'
     * @param string $relationAlias optional alias for the relation
     * @param string $joinType Accepted values are null, 'left join', 'right join', 'inner join'. Defaults to left join.
     *
     * @return ChildOptionChoiceI18nQuery A secondary query class using the current class as primary query
     */
    public function useI18nQuery($locale = 'en_US', $relationAlias = null, $joinType = Criteria::LEFT_JOIN)
    {
        return $this
            ->joinI18n($locale, $relationAlias, $joinType)
            ->useQuery($relationAlias ? $relationAlias : 'OptionChoiceI18n', '\Option\Model\OptionChoiceI18nQuery');
    }

}
