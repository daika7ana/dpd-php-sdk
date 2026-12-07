<?php

declare(strict_types=1);

namespace Daika7ana\Dpd\Tests\Unit;

use Daika7ana\Dpd\DTOs\Common\Addressing\AddressLocation;
use Daika7ana\Dpd\DTOs\Shipments\Addresses\LocalShipmentAddress;
use Daika7ana\Dpd\DTOs\Shipments\AdditionalServices\ShipmentAdditionalServices;
use Daika7ana\Dpd\DTOs\Shipments\AdditionalServices\ShipmentCodAdditionalService;
use Daika7ana\Dpd\DTOs\Shipments\Parties\ShipmentRecipient;
use Daika7ana\Dpd\DTOs\Shipments\Payloads\ShipmentService;
use Daika7ana\Dpd\Enums\Shipments\CodProcessingType;
use PHPUnit\Framework\TestCase;

final class EmptyArrayOmissionTest extends TestCase
{
    public function testEmptyAdditionalServicesAreOmitted(): void
    {
        $payload = (new ShipmentService(
            serviceId: 1,
            additionalServices: new ShipmentAdditionalServices(),
        ))->toArray();

        self::assertArrayNotHasKey('additionalServices', $payload);
    }

    public function testNonEmptyAdditionalServicesAreKept(): void
    {
        $payload = (new ShipmentService(
            serviceId: 1,
            additionalServices: new ShipmentAdditionalServices(
                cod: new ShipmentCodAdditionalService(amount: 10.0, currencyCode: 'RON', processingType: CodProcessingType::Cash),
            ),
        ))->toArray();

        self::assertArrayHasKey('additionalServices', $payload);
        self::assertNotSame([], $payload['additionalServices']);
    }

    public function testEmptyAddressIsOmitted(): void
    {
        $payload = (new ShipmentRecipient(
            address: new LocalShipmentAddress(location: new AddressLocation()),
        ))->toArray();

        self::assertArrayNotHasKey('address', $payload);
    }

    public function testNonEmptyAddressIsKept(): void
    {
        $payload = (new ShipmentRecipient(
            address: new LocalShipmentAddress(
                location: new AddressLocation(countryId: 642, siteName: 'Bucuresti'),
            ),
        ))->toArray();

        self::assertArrayHasKey('address', $payload);
        self::assertSame(['countryId' => 642, 'siteName' => 'Bucuresti'], $payload['address']);
    }
}
