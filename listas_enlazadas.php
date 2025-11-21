<?php
class Nodo {
    public $dato;
    public $siguiente;

    public function __construct($dato) {
        $this->dato = $dato;
        $this->siguiente = null;
    }
}

class Grafo {
    private $adyacencia = []; // Array asociativo: vertice => cabeza de lista enlazada (Nodo)

    public function agregarArista($vertice1, $vertice2) {
        // Agregar vertice2 a la lista de vertice1
        if (!isset($this->adyacencia[$vertice1])) {
            $this->adyacencia[$vertice1] = null;
        }
        $nuevo = new Nodo($vertice2);
        if ($this->adyacencia[$vertice1] == null) {
            $this->adyacencia[$vertice1] = $nuevo;
        } else {
            $actual = $this->adyacencia[$vertice1];
            while ($actual->siguiente != null) {
                $actual = $actual->siguiente;
            }
            $actual->siguiente = $nuevo;
        }

        // Agregar vertice1 a la lista de vertice2 (grafo no dirigido)
        if (!isset($this->adyacencia[$vertice2])) {
            $this->adyacencia[$vertice2] = null;
        }
        $nuevo2 = new Nodo($vertice1);
        if ($this->adyacencia[$vertice2] == null) {
            $this->adyacencia[$vertice2] = $nuevo2;
        } else {
            $actual = $this->adyacencia[$vertice2];
            while ($actual->siguiente != null) {
                $actual = $actual->siguiente;
            }
            $actual->siguiente = $nuevo2;
        }
    }

    public function mostrarGrafo() {
        echo "<h3>representacion del grafo:</h3>";
        foreach ($this->adyacencia as $vertice => $cabeza) {
            $vecinos = [];
            $actual = $cabeza;
            while ($actual != null) {
                $vecinos[] = $actual->dato;
                $actual = $actual->siguiente;
            }
            echo $vertice . " + " . implode(",", $vecinos) . "<br>";
        }
    }

    public function bfs($inicio) {
        $visitados = [];
        $cola = [];
        
        array_push($cola, $inicio);
        $visitados[$inicio] = true;

        echo "<h3>recorrido BFS desde $inicio:</h3>";
        
        while (!empty($cola)) {
            $vertice = array_shift($cola);
            echo $vertice . " ";

            // Recorrer la lista enlazada de vecinos
            $actual = $this->adyacencia[$vertice];
            while ($actual != null) {
                $vecino = $actual->dato;
                if (!isset($visitados[$vecino])) {
                    $visitados[$vecino] = true;
                    array_push($cola, $vecino);
                }
                $actual = $actual->siguiente;
            }
        }
    }
}

$grafo = new Grafo();
$grafo->agregarArista("A","B");
$grafo->agregarArista("A","C");
$grafo->agregarArista("B","C");
$grafo->agregarArista("C","D");
$grafo->agregarArista("C","E");

$grafo->mostrarGrafo();
$grafo->bfs("A");

?>