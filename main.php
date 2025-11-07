<?php

require "program.php";

// ===== MyList (Konsep Interface) =====
echo "===== KONSEP MyList (Interface) =====\n";
$myList = new MyList();
$myList->add("Data 1");
$myList->add("Data 2");
$myList->add("Data 3");

while ($myList->hasNext()) {
    echo $myList->next() . "\n";
}

// ===== ArrayList =====
echo "\n===== ARRAYLIST =====\n";
print_r(getArrayList());

// ===== LinkedList =====
echo "\n===== LINKEDLIST =====\n";
foreach(getLinkedList() as $item) {
    echo $item . "\n";
}

// ===== Stack =====
echo "\n===== STACK (POP) =====\n";
$stack = getStack();
echo $stack->pop() . "\n";

// ===== Queue =====
echo "\n===== QUEUE (DEQUEUE) =====\n";
$queue = getQueue();
echo $queue->dequeue() . "\n";

// ===== HashMap =====
echo "\n===== HASHMAP =====\n";
print_r(getHashMap());

