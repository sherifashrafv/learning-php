<?php

namespace Core;

use Core\Router;

use PDO;

class Database
{
  public $connection;
  public $statement;

  public function __construct($config, $username = 'root', $password = '')
  {
    $dsn = 'mysql:' . http_build_query($config, '', ';');

    $this->connection = new PDO($dsn, $username, $password, [
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  }

  public function query($query, $params = [])
  {
    $this->statement = $this->connection->prepare($query);
    $this->statement->execute($params);

    return $this;
  }

  public function get()
  {
    return $this->statement->fetchAll();
  }

  public function find()
  {
    return $this->statement->fetch();
  }

  public function findAll()
  {
    return $this->statement->fetchAll();
  }

  public function id()
  {
    return $this->connection->lastInsertId();
  }

  public function findOrFail()
  {
    $result = $this->find();

    if (!$result) {
      (new Router())->abort(404);
    }

    return $result;
  }
}
