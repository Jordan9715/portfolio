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
        self::assertSelectorTextContains('h1', 'Bonjour, je suis Jordan');
        self::assertSelectorTextContains('p', 'Bienvenue sur mon portfolio');
        self::assertSelectorTextContains('h2', 'À propos de moi');

        $client->request('GET', '/en');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Hi, I\'m Jordan');
        self::assertSelectorTextContains('p', 'Welcome to my portfolio');
        self::assertSelectorTextContains('h2', 'About me');


        $client->request('GET', '/es');
        self::assertResponseStatusCodeSame(404);

        $client->request('GET', '/');
        self::assertResponseRedirects('/fr');
    }
    
    public function testLanguageSwitch(): void
    {
        $client = static::createClient();

        $client->request('GET', '/fr');
        $client->clickLink('EN');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Hi, I\'m Jordan');

        $client->clickLink('FR');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Bonjour, je suis Jordan');
    }
}
