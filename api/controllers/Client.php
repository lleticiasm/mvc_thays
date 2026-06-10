<?php

use api\core\Controller;

class Client extends Controller {

    // Lista todos os clientes

    public function index() {

        $Client = $this->model( 'Cliente' );

        $data = $Client::findAll();

        $this->view( 'client/index', [ 'cliente' => $data ] );
    }

    // Exibe um cliente pelo ID

    public function show( $id = null ) {

        if ( is_numeric( $id ) ) {

            $Client = $this->model( 'Cliente' );

            $data = $Client::findById( $id );

            $this->view( 'client/show', [ 'cliente' => $data ] );

        } else {

            $this->pageNotFound();

        }

    }
    // Criar um novo cliente

    public function create() {

        if ( $_SERVER[ 'REQUEST_METHOD' ] === 'POST' ) {

            $Client = $this->model( 'Cliente' );

            $Client::create( $_POST );

            header( 'Location: ' . BASE_URL . '/client' );
            exit;
        }
        $this->view( 'client/create');

    }

    // Edita um cliente

    public function edit( $id = null ) {

        if ( is_numeric( $id ) ) {

            $Client = $this->model( 'Cliente' );

            if ( $_SERVER[ 'REQUEST_METHOD' ] === 'POST' ) {

                $Client::updateById( $id, $_POST );

                header( 'Location: ' . BASE_URL . '/client' );
                exit;

            }

            $data = $Client::findById( $id );

            $this->view( 'client/edit', [ 'cliente' => $data ] );

        } else {

            $this->pageNotFound();

        }

    }

    // Remove um cliente

    public function delete( $id = null ) {

        if ( is_numeric( $id ) ) {

            $Client = $this->model( 'Cliente' );

            $Client::deleteById( $id );

            header( 'Location: ' . BASE_URL . '/client' );
            exit;

        } else {

            $this->pageNotFound();

        }

    }

}