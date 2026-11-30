<?php

declare(strict_types=1);

use KeilielOliveira\AutoMaid\Errors\HouseKeeperError;
use KeilielOliveira\AutoMaid\HouseKeeper;
use KeilielOliveira\AutoMaid\ValueObject\Parameter;
use PHPUnit\Framework\TestCase;

final class HouseKeeperTest extends TestCase {
    private HouseKeeper $houseKeeper;

    protected function setUp(): void {
        $this->houseKeeper = new HouseKeeper();
    }

    public function testThrowsErrorWhenParameterNotFoundAndIsNotOptionalAndNotAutomaticallyResolved(): void {
        $parameter = new Parameter( 'arg', ['string'], false );

        $this->expectException( HouseKeeperError::class );
        $this->expectExceptionMessageIs( sprintf( 'Parâmetro não opcional "%s" não encontrado nos dados armazenados.', $parameter->name ) );

        $this->houseKeeper->findParameterInStorage( $parameter );
    }
}
