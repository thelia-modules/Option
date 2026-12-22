<?php

declare(strict_types=1);

/*
 * This file is part of the Thelia package.
 * http://www.thelia.net
 *
 * (c) OpenStudio <info@thelia.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Option\Service\File;

use Option\Exception\OptionFileRefusedException;
use Option\Model\OptionFile;
use Option\Model\OptionProduct;
use Option\Option as OptionModule;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Mime\MimeTypes;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Keeps the files customers attach to an option.
 *
 * Out of the public directory, under a random name without extension: no address leads to
 * one, and nothing on the server would run it. The name the customer gave is only ever text
 * in the database.
 */
class OptionFileStorage
{
    private readonly string $directory;

    public function __construct(
        private readonly OptionFilePolicy $policy,
        // Thelia's own Translator: the only one carrying the module catalogues.
        private readonly TranslatorInterface $translator,
        ?string $directory = null,
    ) {
        $this->directory = $directory ?? THELIA_LOCAL_DIR.'media'.DS.'option';
    }

    /**
     * @param ?string $sender see OptionFileSender::fingerprint()
     *
     * @throws OptionFileRefusedException
     */
    public function store(UploadedFile $upload, OptionProduct $option, ?string $sender = null): OptionFile
    {
        $mimeType = $this->acceptedMimeType($upload);

        $file = (new OptionFile())
            ->setToken(bin2hex(random_bytes(32)))
            ->setOptionId($option->getId())
            ->setOriginalName(self::cleanName($upload->getClientOriginalName()))
            ->setStoredName(bin2hex(random_bytes(16)))
            ->setMimeType($mimeType)
            ->setSize((int) $upload->getSize())
            ->setSender($sender);

        $upload->move($this->directory, $file->getStoredName());
        @chmod($this->path($file), 0640);

        try {
            $file->save();
        } catch (\Throwable $throwable) {
            @unlink($this->path($file));

            throw $throwable;
        }

        return $file;
    }

    public function path(OptionFile $file): string
    {
        return $this->directory.DS.basename((string) $file->getStoredName());
    }

    /**
     * The file first: a row left alone is found again by the next purge, a file is not.
     */
    public function delete(OptionFile $file): void
    {
        $path = $this->path($file);

        if (is_file($path) && !@unlink($path)) {
            throw new \RuntimeException(\sprintf('Could not delete the file %s.', $path));
        }

        $file->delete();
    }

    /**
     * The type is read in the content and has to be one of the extension: the type the
     * browser announces is never looked at.
     *
     * @throws OptionFileRefusedException
     */
    private function acceptedMimeType(UploadedFile $upload): string
    {
        $maxSize = $this->policy->maxSize();
        $isTooLarge = \in_array($upload->getError(), [\UPLOAD_ERR_INI_SIZE, \UPLOAD_ERR_FORM_SIZE], true);

        if ($isTooLarge || ($upload->isValid() && $upload->getSize() > $maxSize)) {
            throw $this->refusal('This file is too large, %limit% MB at most.', ['%limit%' => (int) ($maxSize / 1024 / 1024)]);
        }

        if (!$upload->isValid() || 0 === (int) $upload->getSize()) {
            throw $this->refusal('This file could not be received, please try again.');
        }

        $extension = strtolower($upload->getClientOriginalExtension());
        $mimeTypes = MimeTypes::getDefault();
        $mimeType = $mimeTypes->guessMimeType($upload->getPathname());

        if (!\in_array($extension, $this->policy->extensions(), true)
            || null === $mimeType
            || !\in_array($mimeType, $mimeTypes->getMimeTypes($extension), true)) {
            throw $this->refusal('This type of file is not accepted. Accepted types: %types%.', ['%types%' => implode(', ', $this->policy->extensions())]);
        }

        return $mimeType;
    }

    private static function cleanName(string $name): string
    {
        // Control characters, and the ones that turn the reading order around.
        $name = (string) preg_replace('/[\p{Cc}\p{Cf}\/\\\\]+/u', '', mb_scrub($name, 'UTF-8'));
        $extension = pathinfo($name, \PATHINFO_EXTENSION);

        if (mb_strlen($name) > 200) {
            $name = mb_substr($name, 0, 190).'.'.$extension;
        }

        return $name;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    private function refusal(string $message, array $parameters = []): OptionFileRefusedException
    {
        return new OptionFileRefusedException($this->translator->trans($message, $parameters, OptionModule::DOMAIN_NAME));
    }
}
