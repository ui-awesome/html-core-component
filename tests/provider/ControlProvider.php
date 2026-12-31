<?php

declare(strict_types=1);

namespace uiawesome\html\core\component\tests\provider;

/**
 * Data provider for {@see \uiawesome\html\core\component\tests\ControlTest} test cases.
 */
final class ControlProvider
{
    /**
     * @phpstan-return array<string, array{string}>
     */
    public static function interactiveContent(): array
    {
        return [
            'button' => ['<button type="button">Save</button>'],
            'button in upper case' => ['<BUTTON>Save</BUTTON>'],
            'details' => ['<details><summary>More</summary></details>'],
            'embed' => ['<embed src="/a">Text'],
            'iframe' => ['<iframe title="Map"></iframe>'],
            'input' => ['<input type="text" name="a">Text'],
            'input without attributes' => ['<input>Text'],
            'label' => ['<label>Name</label>'],
            'link' => ['<a class="b" href="/a">Link</a>'],
            'link with href first' => ['<a href="/a">Link</a>'],
            'select' => ['<select><option>A</option></select>'],
            'self-closed embed' => ['<embed/>Text'],
            'tabindex' => ['<span class="a" tabindex="0">Text</span>'],
            'textarea' => ["<textarea\nname=\"a\">Text</textarea>"],
        ];
    }

    /**
     * @phpstan-return array<string, array{string, mixed[], string}>
     */
    public static function named(): array
    {
        return [
            'custom element' => [
                '<button-text>Save</button-text>',
                [],
                '<a><button-text>Save</button-text></a>',
            ],
            'digit' => [
                '0',
                [],
                '<a>0</a>',
            ],
            'encoded markup' => [
                '&lt;button&gt;',
                [],
                '<a>&lt;button&gt;</a>',
            ],
            'hidden input' => [
                '<input name="a" type="hidden">Save',
                [],
                '<a><input name="a" type="hidden">Save</a>',
            ],
            'hidden mark before text' => [
                '<span aria-hidden="true">x</span> Close',
                [],
                '<a><span aria-hidden="true">x</span> Close</a>',
            ],
            'image with single quotes' => [
                "<img src='/a.png' alt='Acme'>",
                [],
                "<a><img src='/a.png' alt='Acme'></a>",
            ],
            'image' => [
                '<img src="/a.png" alt="Acme">',
                [],
                '<a><img src="/a.png" alt="Acme"></a>',
            ],
            'label' => [
                '',
                ['aria-label' => 'Close'],
                '<a aria-label="Close"></a>',
            ],
            'label in an array' => [
                '',
                ['aria' => ['label' => 'Close']],
                '<a aria-label="Close"></a>',
            ],
            'label with a space first' => [
                '',
                ['aria-label' => ' Close'],
                '<a aria-label=" Close"></a>',
            ],
            'labelledby' => [
                '',
                ['aria-labelledby' => 'title'],
                '<a aria-labelledby="title"></a>',
            ],
            'link without target' => [
                '<a class="href">Text</a>',
                [],
                '<a><a class="href">Text</a></a>',
            ],
            'other element that starts with a' => [
                '<abbr>HTML</abbr>',
                [],
                '<a><abbr>HTML</abbr></a>',
            ],
            'title' => [
                '',
                ['title' => 'Close'],
                '<a title="Close"></a>',
            ],
            'title of a drawing' => [
                '<svg><title>Close</title></svg>',
                [],
                '<a><svg><title>Close</title></svg></a>',
            ],
        ];
    }

    /**
     * @phpstan-return array<string, array{string, mixed[]}>
     */
    public static function nameless(): array
    {
        return [
            'blank' => [
                " \n ",
                [],
            ],
            'blank label' => [
                '',
                ['aria-label' => ' '],
            ],
            'drawing' => [
                '<svg><path d="M0 0"/></svg>',
                [],
            ],
            'hidden element with a title' => [
                '<span aria-hidden="true" title="Close"></span>',
                [],
            ],
            'hidden text with single quotes' => [
                "<span aria-hidden='true'>Close</span>",
                [],
            ],
            'image with a blank text in single quotes' => [
                "<img src='/a.png' alt=' '>",
                [],
            ],
            'hidden text' => [
                '<span aria-hidden="true">Close</span>',
                [],
            ],
            'hidden text on several lines' => [
                "<SPAN aria-hidden=\"true\">\nClose\n</SPAN>",
                [],
            ],
            'empty' => [
                '',
                [],
            ],
            'empty label' => [
                '',
                ['aria-label' => ''],
            ],
            'image without text' => [
                '<img src="/a.png" alt="">',
                [],
            ],
            'other attribute' => [
                '',
                ['data-title' => 'Close'],
            ],
        ];
    }
}
