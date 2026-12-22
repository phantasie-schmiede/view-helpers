<?php

declare(strict_types=1);

/*
 * This file is part of PSBits ViewHelpers.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace PSBits\ViewHelpers\Tests\Unit\ViewHelpers;

use PHPUnit\Event\NoPreviousThrowableException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Exception as FrameworkException;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\InvalidArgumentException;
use PHPUnit\Framework\MockObject\Exception;
use PSBits\ViewHelpers\ViewHelpers\FallbackViewHelper;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;

use function array_map;

class FallbackViewHelperTest extends UnitTestCase
{
    /**
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws InvalidArgumentException
     * @throws NoPreviousThrowableException
     */
    #[Test]
    public function aNumericValueIsReturned(): void
    {
        self::assertSame(
            5,
            $this->renderWithValues([
                null,
                5,
            ]),
        );
    }

    /**
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws InvalidArgumentException
     * @throws NoPreviousThrowableException
     */
    #[Test]
    public function nullIsReturnedForAnEmptyValueList(): void
    {
        self::assertNull($this->renderWithValues([]));
    }

    /**
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws InvalidArgumentException
     * @throws NoPreviousThrowableException
     */
    #[Test]
    public function nullIsReturnedWhenEveryValueIsEmpty(): void
    {
        self::assertNull(
            $this->renderWithValues([
                null,
                '',
                0,
                false,
            ]),
        );
    }

    /**
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws InvalidArgumentException
     * @throws NoPreviousThrowableException
     */
    #[Test]
    public function theFirstNonEmptyValueIsReturned(): void
    {
        self::assertSame(
            'x',
            $this->renderWithValues([
                null,
                '',
                'x',
                'y',
            ]),
        );
    }

    /**
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws FrameworkException
     * @throws InvalidArgumentException
     * @throws NoPreviousThrowableException
     */
    #[Test]
    public function valuesIsRegisteredAsARequiredArrayArgument(): void
    {
        $viewHelper  = $this->createInitializedViewHelper();
        $definitions = $viewHelper->prepareArguments();

        self::assertArrayHasKey('values', $definitions);
        self::assertSame('array', $definitions['values']->getType());
        self::assertTrue($definitions['values']->isRequired());
    }

    /**
     * @throws Exception
     * @throws ExpectationFailedException
     * @throws InvalidArgumentException
     * @throws NoPreviousThrowableException
     */
    #[Test]
    public function zeroAndFalseCountAsEmpty(): void
    {
        self::assertSame(
            'y',
            $this->renderWithValues([
                0,
                false,
                null,
                'y',
            ]),
        );
    }

    /**
     * @throws Exception
     * @throws InvalidArgumentException
     * @throws NoPreviousThrowableException
     */
    private function createInitializedViewHelper(): FallbackViewHelper
    {
        $viewHelper = new FallbackViewHelper();
        $viewHelper->setRenderingContext($this->createStub(RenderingContextInterface::class));
        $viewHelper->setRenderChildrenClosure(static fn() => '');
        $viewHelper->initializeArguments();

        return $viewHelper;
    }

    /**
     * @param array<int, mixed> $values
     * @throws Exception
     * @throws InvalidArgumentException
     * @throws NoPreviousThrowableException
     */
    private function renderWithValues(array $values): mixed
    {
        $viewHelper = $this->createInitializedViewHelper();
        $this->setArguments($viewHelper, [
            'values' => $values,
        ]);

        return $viewHelper->render();
    }

    /**
     * prepareArguments() returns ArgumentDefinition objects, not values, so the defaults have
     * to be unwrapped the way ViewHelperNode::evaluate() does before render() is called.
     *
     * @param array<string, mixed> $arguments
     */
    private function setArguments(FallbackViewHelper $viewHelper, array $arguments): void
    {
        $defaults = array_map(
            static fn($definition) => $definition->getDefaultValue(),
            $viewHelper->prepareArguments(),
        );
        $viewHelper->setArguments($arguments + $defaults);
    }
}
