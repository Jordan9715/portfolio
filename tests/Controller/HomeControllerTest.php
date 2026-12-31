<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomeControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();

        $client->request('GET', '/fr');
        self::assertResponseIsSuccessful();

        $client->request('GET', '/en');
        self::assertResponseIsSuccessful();

        $client->request('GET', '/es');
        self::assertResponseStatusCodeSame(404);

        $client->request('GET', '/');
        self::assertResponseRedirects('/fr');
    }
}
