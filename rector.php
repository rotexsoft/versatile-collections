<?php
declare(strict_types=1);

use Rector\Set\ValueObject\SetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
        ->withPhpSets(
            // PHP 5.3 up to 8.3
            php83: true,
        )
        ->withPreparedSets(
            codeQuality: true,
            codingStyle: true,
            deadCode: true,
            typeDeclarations: true,
            typeDeclarationDocblocks: true,
        )
        ->withSkip([
            \Rector\CodeQuality\Rector\Class_\ConvertStaticToSelfRector::class,
            \Rector\DeadCode\Rector\TryCatch\RemoveDeadCatchRector::class,
            \Rector\Php81\Rector\MethodCall\RemoveReflectionSetAccessibleCallsRector::class,
            \Rector\DeadCode\Rector\Concat\RemoveConcatAutocastRector::class,
            \Rector\CodingStyle\Rector\Catch_\CatchExceptionNameMatchingTypeRector::class,
//        \Rector\CodeQuality\Rector\If_\ShortenElseIfRector::class,
//        \Rector\CodingStyle\Rector\Encapsed\EncapsedStringsToSprintfRector::class,
//        \Rector\CodingStyle\Rector\ClassMethod\UnSpreadOperatorRector::class,
//        \Rector\DeadCode\Rector\ClassMethod\RemoveUselessParamTagRector::class,
//        //\Rector\TypeDeclaration\Rector\ClassMethod\AddArrayReturnDocTypeRector::class,
//        \Rector\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector::class,
//        \Rector\Php71\Rector\FuncCall\CountOnNullRector::class,
//        //\Rector\TypeDeclaration\Rector\FunctionLike\ParamTypeDeclarationRector::class,
//        \Rector\DeadCode\Rector\ClassMethod\RemoveUselessParamTagRector::class
    ]);
