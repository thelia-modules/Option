<?php

namespace Option\Model\Base;

use \Exception;
use \PDO;
use Option\Model\OptionChoiceI18n as ChildOptionChoiceI18n;
use Option\Model\OptionChoiceI18nQuery as ChildOptionChoiceI18nQuery;
use Option\Model\Map\OptionChoiceI18nTableMap;
use Propel\Runtime\Propel;
use Propel\Runtime\ActiveQuery\Criteria;
use Propel\Runtime\ActiveQuery\ModelCriteria;
use Propel\Runtime\ActiveQuery\ModelJoin;
use Propel\Runtime\Collection\Collection;
use Propel\Runtime\Collection\ObjectCollection;
use Propel\Runtime\Connection\ConnectionInterface;
use Propel\Runtime\Exception\PropelException;

/**
 * Base class that represents a query for the `option_choice_i18n` table.
 *
 * @method     ChildOptionChoiceI18nQuery orderById($order = Criteria::ASC) Order by the id column
 * @method     ChildOptionChoiceI18nQuery orderByLocale($order = Criteria::ASC) Order by the locale column
 * @method     ChildOptionChoiceI18nQuery orderByTitle($order = Criteria::ASC) Order by the title column
 *
 * @method     ChildOptionChoiceI18nQuery groupById() Group by the id column
 * @method     ChildOptionChoiceI18nQuery groupByLocale() Group by the locale column
 * @method     ChildOptionChoiceI18nQuery groupByTitle() Group by the title column
 *
 * @method     ChildOptionChoiceI18nQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     ChildOptionChoiceI18nQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     ChildOptionChoiceI18nQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     ChildOptionChoiceI18nQuery leftJoinWith($relation) Adds a LEFT JOIN clause and with to the query
 * @method     ChildOptionChoiceI18nQuery rightJoinWith($relation) Adds a RIGHT JOIN clause and with to the query
 * @method     ChildOptionChoiceI18nQuery innerJoinWith($relation) Adds a INNER JOIN clause and with to the query
 *
 * @method     ChildOptionChoiceI18nQuery leftJoinOptionChoice($relationAlias = null) Adds a LEFT JOIN clause to the query using the OptionChoice relation
 * @method     ChildOptionChoiceI18nQuery rightJoinOptionChoice($relationAlias = null) Adds a RIGHT JOIN clause to the query using the OptionChoice relation
 * @method     ChildOptionChoiceI18nQuery innerJoinOptionChoice($relationAlias = null) Adds a INNER JOIN clause to the query using the OptionChoice relation
 *
 * @method     ChildOptionChoiceI18nQuery joinWithOptionChoice($joinType = Criteria::INNER_JOIN) Adds a join clause and with to the query using the OptionChoice relation
 *
 * @method     ChildOptionChoiceI18nQuery leftJoinWithOptionChoice() Adds a LEFT JOIN clause and with to the query using the OptionChoice relation
 * @method     ChildOptionChoiceI18nQuery rightJoinWithOptionChoice() Adds a RIGHT JOIN clause and with to the query using the OptionChoice relation
 * @method     ChildOptionChoiceI18nQuery innerJoinWithOptionChoice() Adds a INNER JOIN clause and with to the query using the OptionChoice relation
 *
 * @method     \Option\Model\OptionChoiceQuery endUse() Finalizes a secondary criteria and merges it with its primary Criteria
 *
 * @method     ChildOptionChoiceI18n|null findOne(?ConnectionInterface $con = null) Return the first ChildOptionChoiceI18n matching the query
 * @method     ChildOptionChoiceI18n findOneOrCreate(?ConnectionInterface $con = null) Return the first ChildOptionChoiceI18n matching the query, or a new ChildOptionChoiceI18n object populated from the query conditions when no match is found
 *
 * @method     ChildOptionChoiceI18n|null findOneById(int $id) Return the first ChildOptionChoiceI18n filtered by the id column
 * @method     ChildOptionChoiceI18n|null findOneByLocale(string $locale) Return the first ChildOptionChoiceI18n filtered by the locale column
 * @method     ChildOptionChoiceI18n|null findOneByTitle(string $title) Return the first ChildOptionChoiceI18n filtered by the title column
 *
 * @method     ChildOptionChoiceI18n requirePk($key, ?ConnectionInterface $con = null) Return the ChildOptionChoiceI18n by primary key and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionChoiceI18n requireOne(?ConnectionInterface $con = null) Return the first ChildOptionChoiceI18n matching the query and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 *
 * @method     ChildOptionChoiceI18n requireOneById(int $id) Return the first ChildOptionChoiceI18n filtered by the id column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionChoiceI18n requireOneByLocale(string $locale) Return the first ChildOptionChoiceI18n filtered by the locale column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 * @method     ChildOptionChoiceI18n requireOneByTitle(string $title) Return the first ChildOptionChoiceI18n filtered by the title column and throws \Propel\Runtime\Exception\EntityNotFoundException when not found
 *
 * @method     ChildOptionChoiceI18n[]|Collection find(?ConnectionInterface $con = null) Return ChildOptionChoiceI18n objects based on current ModelCriteria
 * @psalm-method Collection&\Traversable<ChildOptionChoiceI18n> find(?ConnectionInterface $con = null) Return ChildOptionChoiceI18n objects based on current ModelCriteria
 *
 * @method     ChildOptionChoiceI18n[]|Collection findById(int|array<int> $id) Return ChildOptionChoiceI18n objects filtered by the id column
 * @psalm-method Collection&\Traversable<ChildOptionChoiceI18n> findById(int|array<int> $id) Return ChildOptionChoiceI18n objects filtered by the id column
 * @method     ChildOptionChoiceI18n[]|Collection findByLocale(string|array<string> $locale) Return ChildOptionChoiceI18n objects filtered by the locale column
 * @psalm-method Collection&\Traversable<ChildOptionChoiceI18n> findByLocale(string|array<string> $locale) Return ChildOptionChoiceI18n objects filtered by the locale column
 * @method     ChildOptionChoiceI18n[]|Collection findByTitle(string|array<string> $title) Return ChildOptionChoiceI18n objects filtered by the title column
 * @psalm-method Collection&\Traversable<ChildOptionChoiceI18n> findByTitle(string|array<string> $title) Return ChildOptionChoiceI18n objects filtered by the title column
 *
 * @method     ChildOptionChoiceI18n[]|\Propel\Runtime\Util\PropelModelPager paginate($page = 1, $maxPerPage = 10, ?ConnectionInterface $con = null) Issue a SELECT query based on the current ModelCriteria and uses a page and a maximum number of results per page to compute an offset and a limit
 * @psalm-method \Propel\Runtime\Util\PropelModelPager&\Traversable<ChildOptionChoiceI18n> paginate($page = 1, $maxPerPage = 10, ?ConnectionInterface $con = null) Issue a SELECT query based on the current ModelCriteria and uses a page and a maximum number of results per page to compute an offset and a limit
 */
abstract class OptionChoiceI18nQuery extends ModelCriteria
{
    protected $entityNotFoundExceptionClass = '\\Propel\\Runtime\\Exception\\EntityNotFoundException';

    /**
     * Initializes internal state of \Option\Model\Base\OptionChoiceI18nQuery object.
     *
     * @param string $dbName The database name
     * @param string $modelName The phpName of a model, e.g. 'Book'
     * @param string $modelAlias The alias for the model in this query, e.g. 'b'
     */
    public function __construct($dbName = 'TheliaMain', $modelName = '\\Option\\Model\\OptionChoiceI18n', ?string $modelAlias = null)
    {
        parent::__construct($dbName, $modelName, $modelAlias);
    }

    /**
     * Returns a new ChildOptionChoiceI18nQuery object.
     *
     * @param string $modelAlias The alias of a model in the query
     * @param Criteria $criteria Optional Criteria to build the query from
     *
     * @return ChildOptionChoiceI18nQuery
     */
    public static function create(?string $modelAlias = null, ?Criteria $criteria = null): Criteria
    {
        if ($criteria instanceof ChildOptionChoiceI18nQuery) {
            return $criteria;
        }
        $query = new ChildOptionChoiceI18nQuery();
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
     * $obj = $c->findPk(array(12, 34), $con);
     * </code>
     *
     * @param array[$id, $locale] $key Primary key to use for the query
     * @param ConnectionInterface $con an optional connection object
     *
     * @return ChildOptionChoiceI18n|array|mixed the result, formatted by the current formatter
     */
    public function findPk($key, ?ConnectionInterface $con = null)
    {
        if ($key === null) {
            return null;
        }

        if ($con === null) {
            $con = Propel::getServiceContainer()->getReadConnection(OptionChoiceI18nTableMap::DATABASE_NAME);
        }

        $this->basePreSelect($con);

        if (
            $this->formatter || $this->modelAlias || $this->with || $this->select
            || $this->selectColumns || $this->asColumns || $this->selectModifiers
            || $this->map || $this->having || $this->joins
        ) {
            return $this->findPkComplex($key, $con);
        }

        if ((null !== ($obj = OptionChoiceI18nTableMap::getInstanceFromPool(serialize([(null === $key[0] || is_scalar($key[0]) || is_callable([$key[0], '__toString']) ? (string) $key[0] : $key[0]), (null === $key[1] || is_scalar($key[1]) || is_callable([$key[1], '__toString']) ? (string) $key[1] : $key[1])]))))) {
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
     * @return ChildOptionChoiceI18n A model object, or null if the key is not found
     */
    protected function findPkSimple($key, ConnectionInterface $con)
    {
        $sql = 'SELECT `id`, `locale`, `title` FROM `option_choice_i18n` WHERE `id` = :p0 AND `locale` = :p1';
        try {
            $stmt = $con->prepare($sql);
            $stmt->bindValue(':p0', $key[0], PDO::PARAM_INT);
            $stmt->bindValue(':p1', $key[1], PDO::PARAM_STR);
            $stmt->execute();
        } catch (Exception $e) {
            Propel::log($e->getMessage(), Propel::LOG_ERR);
            throw new PropelException(sprintf('Unable to execute SELECT statement [%s]', $sql), 0, $e);
        }
        $obj = null;
        if ($row = $stmt->fetch(\PDO::FETCH_NUM)) {
            /** @var ChildOptionChoiceI18n $obj */
            $obj = new ChildOptionChoiceI18n();
            $obj->hydrate($row);
            OptionChoiceI18nTableMap::addInstanceToPool($obj, serialize([(null === $key[0] || is_scalar($key[0]) || is_callable([$key[0], '__toString']) ? (string) $key[0] : $key[0]), (null === $key[1] || is_scalar($key[1]) || is_callable([$key[1], '__toString']) ? (string) $key[1] : $key[1])]));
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
     * @return ChildOptionChoiceI18n|array|mixed the result, formatted by the current formatter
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
     * $objs = $c->findPks(array(array(12, 56), array(832, 123), array(123, 456)), $con);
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
        $this->addUsingAlias(OptionChoiceI18nTableMap::COL_ID, $key[0], Criteria::EQUAL);
        $this->addUsingAlias(OptionChoiceI18nTableMap::COL_LOCALE, $key[1], Criteria::EQUAL);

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
        if (empty($keys)) {
            $this->add(null, '1<>1', Criteria::CUSTOM);

            return $this;
        }
        foreach ($keys as $key) {
            $cton0 = $this->getNewCriterion(OptionChoiceI18nTableMap::COL_ID, $key[0], Criteria::EQUAL);
            $cton1 = $this->getNewCriterion(OptionChoiceI18nTableMap::COL_LOCALE, $key[1], Criteria::EQUAL);
            $cton0->addAnd($cton1);
            $this->addOr($cton0);
        }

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
     * @see       filterByOptionChoice()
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
                $this->addUsingAlias(OptionChoiceI18nTableMap::COL_ID, $id['min'], Criteria::GREATER_EQUAL);
                $useMinMax = true;
            }
            if (isset($id['max'])) {
                $this->addUsingAlias(OptionChoiceI18nTableMap::COL_ID, $id['max'], Criteria::LESS_EQUAL);
                $useMinMax = true;
            }
            if ($useMinMax) {
                return $this;
            }
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionChoiceI18nTableMap::COL_ID, $id, $comparison);

        return $this;
    }

    /**
     * Filter the query on the locale column
     *
     * Example usage:
     * <code>
     * $query->filterByLocale('fooValue');   // WHERE locale = 'fooValue'
     * $query->filterByLocale('%fooValue%', Criteria::LIKE); // WHERE locale LIKE '%fooValue%'
     * $query->filterByLocale(['foo', 'bar']); // WHERE locale IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $locale The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByLocale($locale = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($locale)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionChoiceI18nTableMap::COL_LOCALE, $locale, $comparison);

        return $this;
    }

    /**
     * Filter the query on the title column
     *
     * Example usage:
     * <code>
     * $query->filterByTitle('fooValue');   // WHERE title = 'fooValue'
     * $query->filterByTitle('%fooValue%', Criteria::LIKE); // WHERE title LIKE '%fooValue%'
     * $query->filterByTitle(['foo', 'bar']); // WHERE title IN ('foo', 'bar')
     * </code>
     *
     * @param string|string[] $title The value to use as filter.
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByTitle($title = null, ?string $comparison = null)
    {
        if (null === $comparison) {
            if (is_array($title)) {
                $comparison = Criteria::IN;
            }
        }

        $this->addUsingAlias(OptionChoiceI18nTableMap::COL_TITLE, $title, $comparison);

        return $this;
    }

    /**
     * Filter the query by a related \Option\Model\OptionChoice object
     *
     * @param \Option\Model\OptionChoice|ObjectCollection $optionChoice The related object(s) to use as filter
     * @param string|null $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
     *
     * @throws \Propel\Runtime\Exception\PropelException
     *
     * @return $this The current query, for fluid interface
     */
    public function filterByOptionChoice($optionChoice, ?string $comparison = null)
    {
        if ($optionChoice instanceof \Option\Model\OptionChoice) {
            return $this
                ->addUsingAlias(OptionChoiceI18nTableMap::COL_ID, $optionChoice->getId(), $comparison);
        } elseif ($optionChoice instanceof ObjectCollection) {
            if (null === $comparison) {
                $comparison = Criteria::IN;
            }

            $this
                ->addUsingAlias(OptionChoiceI18nTableMap::COL_ID, $optionChoice->toKeyValue('PrimaryKey', 'Id'), $comparison);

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
    public function joinOptionChoice(?string $relationAlias = null, ?string $joinType = 'LEFT JOIN')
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
    public function useOptionChoiceQuery(?string $relationAlias = null, string $joinType = 'LEFT JOIN')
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
        ?string $joinType = 'LEFT JOIN'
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
     * Exclude object from result
     *
     * @param ChildOptionChoiceI18n $optionChoiceI18n Object to remove from the list of results
     *
     * @return $this The current query, for fluid interface
     */
    public function prune($optionChoiceI18n = null)
    {
        if ($optionChoiceI18n) {
            $this->addCond('pruneCond0', $this->getAliasedColName(OptionChoiceI18nTableMap::COL_ID), $optionChoiceI18n->getId(), Criteria::NOT_EQUAL);
            $this->addCond('pruneCond1', $this->getAliasedColName(OptionChoiceI18nTableMap::COL_LOCALE), $optionChoiceI18n->getLocale(), Criteria::NOT_EQUAL);
            $this->combine(array('pruneCond0', 'pruneCond1'), Criteria::LOGICAL_OR);
        }

        return $this;
    }

    /**
     * Deletes all rows from the option_choice_i18n table.
     *
     * @param ConnectionInterface $con the connection to use
     * @return int The number of affected rows (if supported by underlying database driver).
     */
    public function doDeleteAll(?ConnectionInterface $con = null): int
    {
        if (null === $con) {
            $con = Propel::getServiceContainer()->getWriteConnection(OptionChoiceI18nTableMap::DATABASE_NAME);
        }

        // use transaction because $criteria could contain info
        // for more than one table or we could emulating ON DELETE CASCADE, etc.
        return $con->transaction(function () use ($con) {
            $affectedRows = 0; // initialize var to track total num of affected rows
            $affectedRows += parent::doDeleteAll($con);
            // Because this db requires some delete cascade/set null emulation, we have to
            // clear the cached instance *after* the emulation has happened (since
            // instances get re-added by the select statement contained therein).
            OptionChoiceI18nTableMap::clearInstancePool();
            OptionChoiceI18nTableMap::clearRelatedInstancePool();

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
            $con = Propel::getServiceContainer()->getWriteConnection(OptionChoiceI18nTableMap::DATABASE_NAME);
        }

        $criteria = $this;

        // Set the correct dbName
        $criteria->setDbName(OptionChoiceI18nTableMap::DATABASE_NAME);

        // use transaction because $criteria could contain info
        // for more than one table or we could emulating ON DELETE CASCADE, etc.
        return $con->transaction(function () use ($con, $criteria) {
            $affectedRows = 0; // initialize var to track total num of affected rows

            OptionChoiceI18nTableMap::removeInstanceFromPool($criteria);

            $affectedRows += ModelCriteria::delete($con);
            OptionChoiceI18nTableMap::clearRelatedInstancePool();

            return $affectedRows;
        });
    }

}
