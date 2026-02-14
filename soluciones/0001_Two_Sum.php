<?php

/**
 * 1. Two Sum
 * 
 * Dado un arreglo de enteros, devolver los índices de los dos números tal que sumen
 * un objetivo específico.
 */

class Solution {
    /**
     * @param Integer[] $nums
     * @param Integer $target
     * @return Integer[]
     */
    function twoSum($nums, $target) {
        $seen = [];
        foreach ($nums as $i => $num) {
            $need = $target - $num;
            if (isset($seen[$need])) {
                return [$seen[$need], $i];
            }
            $seen[$num] = $i;
        }
        return [];
    }
}
