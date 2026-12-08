<?php

namespace Aerni\SocialLinks\Channels;

class Mastodon extends BaseChannel
{
    protected string $shareBaseUrl = 'https://share.joinmastodon.org';

    protected bool $shareUrlFragment = true;

    protected function shareUrlParams(): array
    {
        return [
            'text' => $this->params->get('text') ?? $this->params->get('url'),
        ];
    }
}
