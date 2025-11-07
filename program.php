<?php

// ================== INTERFACE ==================
interface CollectionInterface {
    public function add($item);
    public function remove($item);
    public function size();
}

interface ListInterface extends CollectionInterface {
    public function get($index);
}

interface QueueInterface extends CollectionInterface {
    public function enqueue($item);
    public function dequeue();
}

interface MapInterface {
    public function put($key, $value);
    public function get($key);
}

interface IteratorInterface {
    public function hasNext();
    public function next();
}

// ================== IMPLEMENTASI MANUAL (MyList) ==================
class MyList implements ListInterface, IteratorInterface {
    private $items = [];
    private $position = 0;

    public function add($item) {
        $this->items[] = $item;
    }

    public function remove($item) {
        unset($this->items[array_search($item, $this->items)]);
        $this->items = array_values($this->items);
    }

    public function size() {
        return count($this->items);
    }

    public function get($index) {
        return $this->items[$index];
    }

    public function hasNext() {
        return $this->position < $this->size();
    }

    public function next() {
        return $this->items[$this->position++];
    }
}

// ================== IMPLEMENTASI STRUKTUR DATA PHP ==================

// ArrayList
function getArrayList() {
    return ["Wendy", "Virtus", "Informatics"];
}

// LinkedList
function getLinkedList() {
    $list = new SplDoublyLinkedList();
    $list->push("Senin");
    $list->push("Selasa");
    $list->push("Rabu");
    return $list;
}

// Stack
function getStack() {
    $stack = new SplStack();
    $stack->push("Item A");
    $stack->push("Item B");
    $stack->push("Item C");
    return $stack;
}

// Queue
function getQueue() {
    $queue = new SplQueue();
    $queue->enqueue("Antrian 1");
    $queue->enqueue("Antrian 2");
    $queue->enqueue("Antrian 3");
    return $queue;
}

// HashMap
function getHashMap() {
    return [
        "nama" => "Wendy Virtus",
        "shift" => "C",
        "matkul" => "Struktur Data"
    ];
}

