<?php
class Nodo {
    public $valor;
    public $izquierdo;
    public $derecho;

    public function __construct($valor) {
        $this->valor = $valor;
        $this ->izquierdo = null;
        $this ->derecho = null;
    }
}

class ArbolBinario {
    public $raiz;

    public function __construct() {
        $this->raiz = null;
    }

    public function insertar($valor): void {
        $nuevoNodo = new Nodo(valor: $valor);
        if ($this->raiz === null) {
            $this->raiz = $nuevoNodo;
        } else {
            $this->insertarNodo(nodoActual: $this->raiz, nuevoNodo);
        }
    }

    private function insertarNodo($nodoActual, $nuevoNodo): void {
        if($nuevoNodo->$valor < $nodoActual->$valor) {
            if ($nodoActual->izquierdo === null) {
                $nodoActual->izquierdo = $nuevoNodo;
            } else {
                $this->insertarNodo(nodoActual: $nodoActual->$izquierdo);
            }
        } else {
            if ($nodoActual->derecho === null) {
                $nodoActual->derecho = $nuevoNodo;
            } else {
                $this->insertarNodo($nodoActual->$derecho);
            }
        }
    }

    public function recorrerEnOrden ($nodo): void {
        if($nodo !== null) {
            $this->recorrerEnOrden(nodo: $nodo->izquierdo);
            echo $nodo->valor . " ";
            $this->recorrerEnOrden(nodo: $nodo->derecho);
        }
    }
}
 $arbol = new ArbolBinario();
 $arbol->insertar(valor: 8);
 $arbol->insertar(valor: 3);
 $arbol->insertar(valor: 10);
 $arbol->insertar(valor: 1);
 $arbol->insertar(valor: 6);
 $arbol->insertar(valor: 14);
 $arbol->insertar(valor: 4);
 $arbol->insertar(valor: 7);
 $arbol->insertar(valor: 13);

 echo "<h3> recorrido en orden de arbol:</h3>";
 $arbol->recorrerEnOrden(nodo: $arbol->raiz);
 ?>