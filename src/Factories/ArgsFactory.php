<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Factories;

use KeilielOliveira\AutoMaid\Errors\AutoMaidError;
use KeilielOliveira\AutoMaid\Errors\MaidError;
use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\Maid;
use KeilielOliveira\AutoMaid\Validations\GeneralValidations;
use KeilielOliveira\AutoMaid\ValueObject\ArgSchema;
use KeilielOliveira\AutoMaid\ValueObject\ArgValue;
use KeilielOliveira\AutoMaid\ValueObject\ErrorTemplate;

class ArgsFactory {
    private GeneralValidations $validator;

    public function __construct( private readonly HouseKeeper $houseKeeper ) {
        $this->validator = new GeneralValidations();
    }

    /**
     * @param class-string|callable-string   $classOrFunction
     * @param ArgSchema[]                    $schemas
     * @param array<non-empty-string, mixed> $args
     *
     * @return mixed[]
     */
    public function findArgs( string $classOrFunction, array $schemas, array $args = [] ): array {
        $error = new ErrorTemplate( MaidError::class, 'Classe "%s" não encontrada.' );
        $this->validator->hasClassOrFunction( $classOrFunction, $error );
        $foundArgs = [];

        foreach ( $schemas as $i => $schema ) {
            if ( !$schema instanceof ArgSchema ) {
                throw new AutoMaidError( sprintf( 'Item "%s" dos esquemas de argumentos recebidos por "%s" não é um "%s".', $i, $this::class, ArgSchema::class ) );
            }

            if ( array_key_exists( $schema->name, $args ) ) {
                $arg = $args[$schema->name];
            } else {
                $result = $this->tryFoundArgInHouseKeeper( $classOrFunction, $schema );

                if ( $result->found ) {
                    $arg = $result;
                } else {
                    $arg = $this->tryAutoResolveArg( $classOrFunction, $schema, $args );
                }

                if ( !$arg->found ) {
                    if ( $schema->isOptional ) {
                        continue;
                    }

                    throw new MaidError( sprintf( 'Argumento "$%s" da classe "%s" não pode ser resolvido.', $schema->name, $classOrFunction ) );
                }

                $arg = $arg->arg;
            }

            $this->validateArgType( $classOrFunction, $schema, $arg );
            $foundArgs[$schema->name] = $arg;
        }

        return $foundArgs;
    }

    /**
     * @param class-string|callable-string $classOrFunction
     */
    private function tryFoundArgInHouseKeeper( string $classOrFunction, ArgSchema $schema ): ArgValue {
        $result = $this->houseKeeper->findInDefaultArgs( $classOrFunction, $schema->name );

        if ( $result->found ) {
            return $result;
        }

        $result = $this->houseKeeper->findInGeneralArgs( $schema->name );

        if ( $result->found ) {
            return $result;
        }

        foreach ( $schema->type as $type ) {
            if ( interface_exists( $type ) ) {
                $response = $this->houseKeeper->findInBindings( $type );

                if ( $response->found ) {
                    /** @var class-string $type */
                    $type = $response->arg;
                }
            }

            if ( class_exists( $type ) ) {
                $result = $this->houseKeeper->findInInstances( $type );

                if ( $result->found ) {
                    return $result;
                }
            }
        }

        return new ArgValue( false );
    }

    /**
     * @param array<non-empty-string, mixed> $args
     */
    private function tryAutoResolveArg( string $class, ArgSchema $schema, array $args ): ArgValue {
        foreach ( $schema->type as $type ) {
            if ( class_exists( $type ) || interface_exists( $type ) ) {
                try {
                    $this->validateIsInLoop( $class, $type, $schema );
                    $this->houseKeeper->setInTrace( $type );
                    $object = ( new Maid( $this->houseKeeper ) )->use( $args )->new( $type );

                    return new ArgValue( true, $object );
                } catch ( AutoMaidError $e ) {
                    if ( $e->isAbsolute() ) {
                        throw $e;
                    }
                } finally {
                    $this->houseKeeper->removeFromTrace();
                }
            }
        }

        return new ArgValue( false );
    }

    private function validateArgType( string $class, ArgSchema $schema, mixed $arg ): void {
        foreach ( $schema->type as $type ) {
            if ( class_exists( $type ) && $arg instanceof $type ) {
                return;
            }

            if ( interface_exists( $type ) && $arg instanceof $type ) {
                return;
            }

            if ( get_debug_type( $arg ) === $type ) {
                return;
            }

            if ( 'int' === get_debug_type( $arg ) && 'float' === $type ) {
                return;
            }
        }

        if ( in_array( 'mixed', $schema->type ) ) {
            return;
        }

        throw new MaidError( sprintf( 'Argumento "$%s" da classe ou função "%s" esperava um dos seguintes tipos (%s), mas recebeu "%s".', $schema->name, $class, implode( '|', $schema->type ), get_debug_type( $arg ) ) );
    }

    private function validateIsInLoop( string $class, string $type, ArgSchema $schema ): void {
        $response = $this->houseKeeper->findInTrace( $type );

        if ( $response->found ) {
            throw new MaidError( sprintf( 'Loop detectado no argumento "$%s" da classe "%s".', $schema->name, $class ), [], true );
        }
    }
}
