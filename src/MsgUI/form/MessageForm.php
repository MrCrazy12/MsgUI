<?php

declare(strict_types=1);

namespace MsgUI\form;

use pocketmine\form\Form;
use pocketmine\player\Player;

final class MessageForm implements Form{
    public function __construct(
        private string $title,
        private string $content,
        private string $button1 = "OK",
        private string $button2 = "Close"
    ){
    }

    public function jsonSerialize(): array{
        return [
            "type" => "modal",
            "title" => $this->title,
            "content" => $this->content,
            "button1" => $this->button1,
            "button2" => $this->button2,
        ];
    }

    public function handleResponse(Player $player, $data): void{
        // No action required for a pure message form.
    }
}
