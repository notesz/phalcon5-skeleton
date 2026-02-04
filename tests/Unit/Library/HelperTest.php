<?php

declare(strict_types=1);

namespace Tests\Unit\Library;

use Tests\_support\TestCase;
use Skeleton\Library\Helper;

class HelperTest extends TestCase
{
    // --- getFriendlyName ---

    public function testGetFriendlyNameBasicSlug(): void
    {
        $this->assertSame('hello-world', Helper::getFriendlyName('Hello World'));
    }

    public function testGetFriendlyNameAccentedCharacters(): void
    {
        $this->assertSame('ez-egy-nev', Helper::getFriendlyName('Ez egy nev'));
    }

    public function testGetFriendlyNameHungarianCharacters(): void
    {
        $this->assertSame('arvizturo-tukorfurogep', Helper::getFriendlyName('Arvizturo tukorfurogep'));
    }

    public function testGetFriendlyNameHungarianAccents(): void
    {
        // A, a -> A, a; E, e -> E, e; etc. via str_replace mapping
        $this->assertSame('a-e-i-o-o-u-u', Helper::getFriendlyName('A E I O O U U'));
    }

    public function testGetFriendlyNameSpecialCharactersRemoved(): void
    {
        $this->assertSame('hello-world', Helper::getFriendlyName('Hello! @World#'));
    }

    public function testGetFriendlyNameLeadingTrailingHyphensRemoved(): void
    {
        $this->assertSame('hello', Helper::getFriendlyName('--hello--'));
    }

    public function testGetFriendlyNameConsecutiveSpacesCollapsed(): void
    {
        $this->assertSame('a-b', Helper::getFriendlyName('a     b'));
    }

    public function testGetFriendlyNameRespectsLimit(): void
    {
        $result = Helper::getFriendlyName('This is a very long string that should be truncated', 10);
        $this->assertLessThanOrEqual(10, strlen($result));
    }

    public function testGetFriendlyNameEmptyString(): void
    {
        $this->assertSame('', Helper::getFriendlyName(''));
    }

    public function testGetFriendlyNameGermanUmlaut(): void
    {
        $this->assertSame('uber', Helper::getFriendlyName('Uber'));
    }

    public function testGetFriendlyNameNumbers(): void
    {
        $this->assertSame('test-123', Helper::getFriendlyName('Test 123'));
    }

    // --- getFileSizeFormat ---

    public function testGetFileSizeFormatBytes(): void
    {
        $this->assertSame('100 B', Helper::getFileSizeFormat(100));
    }

    public function testGetFileSizeFormatKilobytes(): void
    {
        $this->assertSame('1 KB', Helper::getFileSizeFormat(1024));
    }

    public function testGetFileSizeFormatMegabytes(): void
    {
        $this->assertSame('1 MB', Helper::getFileSizeFormat(1048576));
    }

    public function testGetFileSizeFormatGigabytes(): void
    {
        $this->assertSame('1 GB', Helper::getFileSizeFormat(1073741824));
    }

    public function testGetFileSizeFormatTerabytes(): void
    {
        $this->assertSame('1 TB', Helper::getFileSizeFormat(1099511627776));
    }

    public function testGetFileSizeFormatWithDecimals(): void
    {
        // 1.5 KB = 1536 bytes, comma as decimal separator
        $this->assertSame('1,5 KB', Helper::getFileSizeFormat(1536));
    }

    // --- getRandomString ---

    public function testGetRandomStringDefaultLength(): void
    {
        $result = Helper::getRandomString();
        $this->assertSame(20, strlen($result));
    }

    public function testGetRandomStringCustomLength(): void
    {
        $result = Helper::getRandomString(10);
        $this->assertSame(10, strlen($result));
    }

    public function testGetRandomStringIsHexadecimal(): void
    {
        $result = Helper::getRandomString(20);
        $this->assertMatchesRegularExpression('/^[0-9a-f]+$/', $result);
    }

    public function testGetRandomStringUniqueness(): void
    {
        $a = Helper::getRandomString(20);
        $b = Helper::getRandomString(20);
        $this->assertNotSame($a, $b);
    }

    // --- getUuid ---

    public function testGetUuidFormat(): void
    {
        $uuid = Helper::getUuid();
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/',
            $uuid
        );
    }

    public function testGetUuidUniqueness(): void
    {
        $a = Helper::getUuid();
        $b = Helper::getUuid();
        $this->assertNotSame($a, $b);
    }

    // --- getClientIp ---

    public function testGetClientIpFromRemoteAddr(): void
    {
        $backup = $_ENV;

        $_ENV['HTTP_CLIENT_IP'] = '';
        $_ENV['HTTP_X_FORWARDED_FOR'] = '';
        $_ENV['HTTP_X_FORWARDED'] = '';
        $_ENV['HTTP_FORWARDED_FOR'] = '';
        $_ENV['HTTP_FORWARDED'] = '';
        $_ENV['REMOTE_ADDR'] = '192.168.1.1';

        $this->assertSame('192.168.1.1', Helper::getClientIp());

        $_ENV = $backup;
    }

    public function testGetClientIpPrefersClientIp(): void
    {
        $backup = $_ENV;

        $_ENV['HTTP_CLIENT_IP'] = '10.0.0.1';
        $_ENV['HTTP_X_FORWARDED_FOR'] = '';
        $_ENV['HTTP_X_FORWARDED'] = '';
        $_ENV['HTTP_FORWARDED_FOR'] = '';
        $_ENV['HTTP_FORWARDED'] = '';
        $_ENV['REMOTE_ADDR'] = '192.168.1.1';

        $this->assertSame('10.0.0.1', Helper::getClientIp());

        $_ENV = $backup;
    }

    public function testGetClientIpPrefersXForwardedFor(): void
    {
        $backup = $_ENV;

        $_ENV['HTTP_CLIENT_IP'] = '';
        $_ENV['HTTP_X_FORWARDED_FOR'] = '10.0.0.2';
        $_ENV['HTTP_X_FORWARDED'] = '';
        $_ENV['HTTP_FORWARDED_FOR'] = '';
        $_ENV['HTTP_FORWARDED'] = '';
        $_ENV['REMOTE_ADDR'] = '192.168.1.1';

        $this->assertSame('10.0.0.2', Helper::getClientIp());

        $_ENV = $backup;
    }
}
