<?php

use api\core\Controller;

class Category extends Controller {

    // Lista todas as categorias

    public function index() {

        $Category = $this->model( 'Categoria' );

        $data = $Category::findAll();

        $this->view( 'category/index', [ 'category' => $data ] );
    }

    // Exibe uma categoria pelo ID

    public function show( $id = null ) {

        if ( is_numeric( $id ) ) {

            $Category = $this->model( 'Categoria' );

            $data = $Category::findById( $id );

            $this->view( 'category/show', [ 'category' => $data ] );

        } else {

            $this->pageNotFound();

        }

    }
    // Criar uma categoria

    public function create() {

        if ( $_SERVER[ 'REQUEST_METHOD' ] === 'POST' ) {

            $Category = $this->model( 'Categoria' );

            $Category::create( $_POST );

            header( 'Location: ' . BASE_URL . '/category' );
            exit;
        }
        $this->view( 'category/create');

    }

    // Edita uma categoria

    public function edit( $id = null ) {

        if ( is_numeric( $id ) ) {

            $Category = $this->model( 'Categoria' );

            if ( $_SERVER[ 'REQUEST_METHOD' ] === 'POST' ) {

                $Category::updateById( $id, $_POST );

                header( 'Location: ' . BASE_URL . '/category' );
                exit;

            }

            $data = $Category::findById( $id );

            $this->view( 'category/edit', [ 'category' => $data ] );

        } else {

            $this->pageNotFound();

        }

    }

    // Remove uma categoria

    public function delete( $id = null ) {

        if ( is_numeric( $id ) ) {

            $Category = $this->model( 'Categoria' );

            $Category::deleteById( $id );

            header( 'Location: ' . BASE_URL . '/category' );
            exit;

        } else {

            $this->pageNotFound();

        }

    }

}