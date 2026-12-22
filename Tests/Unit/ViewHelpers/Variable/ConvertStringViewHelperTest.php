<?php

declare(strict_types=1);

/*
 * This file is part of PSBits ViewHelpers.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace PSBits\ViewHelpers\Tests\Unit\ViewHelpers\Variable;

use Error;
use InvalidArgumentException as GlobalInvalidArgumentException;
use JsonException;
use PHPUnit\Event\NoPreviousThrowableException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\InvalidArgumentException;
use PHPUnit\Framework\MockObject\Exception;
use PSBits\ViewHelpers\ViewHelpers\Variable\ConvertStringViewHelper;
use Psr\Container\ContainerExceptionInterface;
use ReflectionException;
use RuntimeException;
use TYPO3\CMS\Extbase\Configuration\Exception\NoServerRequestGivenException;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;

use function array_map;

class ConvertStringViewHelperTest extends UnitTestCase
{
    /**
     * @throws ContainerExceptionInterface
     * @throws Error
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws GlobalInvalidArgumentException
     * @throws JsonException
     * @throws NoServerRequestGivenException // t3:14
     * @throws ReflectionException
     * @throws RuntimeException
     */
    #[Test]
    public function aFloatStringIsConvertedToAFloat(): void
    {
        self::assertSame(4.5, $this->render('4.5'));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws Error
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws GlobalInvalidArgumentException
     * @throws JsonException
     * @throws NoServerRequestGivenException // t3:14
     * @throws ReflectionException
     * @throws RuntimeException
     */
    #[Test]
    public function aMissingStringYieldsNull(): void
    {
        self::assertNull($this->render(null));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws Error
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws GlobalInvalidArgumentException
     * @throws JsonException
     * @throws NoServerRequestGivenException // t3:14
     * @throws ReflectionException
     * @throws RuntimeException
     */
    #[Test]
    public function anEmptyStringIsReturnedAsIs(): void
    {
        self::assertSame('', $this->render(''));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws Error
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws GlobalInvalidArgumentException
     * @throws JsonException
     * @throws NoServerRequestGivenException // t3:14
     * @throws ReflectionException
     * @throws RuntimeException
     */
    #[Test]
    public function anIntegerStringIsConvertedToAnInteger(): void
    {
        self::assertSame(42, $this->render('42'));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws Error
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws GlobalInvalidArgumentException
     * @throws JsonException
     * @throws NoServerRequestGivenException // t3:14
     * @throws ReflectionException
     * @throws RuntimeException
     */
    #[Test]
    public function aNonNumericStringIsReturnedAsIs(): void
    {
        self::assertSame('abc', $this->render('abc'));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws Error
     * @throws Exception
     * @throws GlobalInvalidArgumentException
     * @throws InvalidArgumentException
     * @throws JsonException
     * @throws NoPreviousThrowableException
     * @throws NoServerRequestGivenException // t3:14
     * @throws ReflectionException
     * @throws RuntimeException
     */
    private function render(?string $string): mixed
    {
        $viewHelper = new ConvertStringViewHelper();
        $viewHelper->setRenderingContext($this->createStub(RenderingContextInterface::class));
        $viewHelper->setRenderChildrenClosure(static fn() => '');
        $viewHelper->initializeArguments();
        $defaults = array_map(
            static fn($definition) => $definition->getDefaultValue(),
            $viewHelper->prepareArguments(),
        );
        $viewHelper->setArguments([
            'string' => $string,
        ] + $defaults);

        return $viewHelper->render();
    }
}
