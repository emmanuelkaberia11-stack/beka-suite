<?php
/**
 * Walled Garden Manager scaffold.
 */
class WalledGardenManagerController
{
    public static function compileRules(array $rules): array
    {
        return [
            'status' => 'success',
            'rules' => $rules,
        ];
    }
}
