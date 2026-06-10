<?php

namespace api\models;

use api\core\Database;
use PDO;

class Cliente {

    public static function findAll() {
        $conn = new Database();
        $result = $conn->executeQuery( 'SELECT * FROM clientes order by id asc' );
        return $result->fetchAll( PDO::FETCH_ASSOC );
    }

    public static function findById( int $id ) {
        $conn = new Database();
        $result = $conn->executeQuery( 'SELECT * FROM clientes WHERE id = :ID LIMIT 1', array(
            ':ID' => $id
        ) );

        return $result->fetch( PDO::FETCH_ASSOC );
    }

    public static function create( array $data ) {

        $conn = new Database();

        return $conn->executeQuery(
            'INSERT INTO clientes (nome, email, cpf) 
       Values (:NOME, :EMAIL, :CPF) ',
            array(
                ':NOME' => $data[ 'nome' ],
                ':EMAIL' => $data[ 'email' ],
                ':CPF' => $data[ 'cpf' ]
            )
        );
    }

    public static function updateById(int $id, array $data)
    {
        $conn = new Database();

        return $conn->executeQuery(
            'UPDATE clientes
            SET
                nome = :NOME,
                email = :EMAIL,
                cpf = :CPF
            WHERE id = :ID',
            array(
                ':NOME'  => $data['nome'],
                ':EMAIL' => $data['email'],
                ':CPF'   => $data['cpf'],
                ':ID'    => $id
            )
        );
    }

    public static function deleteById( int $id ) {

        $conn = new Database();

        return $conn->executeQuery(
            'DELETE FROM clientes WHERE id = :ID',
            array(
                ':ID' => $id
            )
        );
    }

}
