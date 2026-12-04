<?php

declare(strict_types=1);

namespace KeilielOliveira\AutoMaid\Errors;

class AutoMaidError extends \Exception {
    /** @var \Throwable[] */
    private array $previous;
    private bool $absolute;

    /**
     * @param \Throwable[] $previous
     */
    public function __construct( string $message, array $previous = [], bool $absolute = false ) {
        $this->previous = $previous;
        $this->absolute = $absolute;

        parent::__construct( $message );
    }

    public function isAbsolute(): bool {
        return $this->absolute;
    }

    public function getPreviousMessages(): string {
        $message = '';

        foreach ( $this->previous as $e ) {
            $message .= sprintf( "%s: %s\n", $e::class, $e->getMessage() );
        }

        return $message;
    }
}
