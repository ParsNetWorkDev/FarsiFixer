<?php

declare(strict_types=1);

namespace mrlemonir\farsifixer;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\ClientboundPacket;
use pocketmine\network\mcpe\protocol\ModalFormRequestPacket;
use pocketmine\network\mcpe\protocol\SetTitlePacket;
use pocketmine\network\mcpe\protocol\TextPacket;
use pocketmine\plugin\PluginBase;

final class Main extends PluginBase implements Listener{

	protected function onEnable(): void{
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	public function onChat(PlayerChatEvent $event): void{
		$event->setMessage(PersianUtils::fix($event->getMessage()));
	}

	public function onPacketSend(DataPacketSendEvent $event): void{
		$packets = $event->getPackets();
		$newPackets = [];
		$changed = false;
		foreach($packets as $packet){
			$fixed = $this->tryFixPacket($packet);
			if($fixed !== null){
				$newPackets[] = $fixed;
				$changed = true;
			}else{
				$newPackets[] = $packet;
			}
		}
		if(!$changed){
			return;
		}
		$event->cancel();
		foreach($event->getTargets() as $target){
			foreach($newPackets as $packet){
				$target->sendDataPacket($packet);
			}
		}
	}

	private function tryFixPacket(ClientboundPacket $packet): ?ClientboundPacket{
		if($packet instanceof ModalFormRequestPacket){
			return $this->fixModalForm($packet);
		}
		if($packet instanceof TextPacket){
			return $this->fixTextPacket($packet);
		}
		if($packet instanceof SetTitlePacket){
			return $this->fixTitlePacket($packet);
		}
		return null;
	}

	private function fixModalForm(ModalFormRequestPacket $packet): ?ModalFormRequestPacket{
		try{
			$decoded = json_decode($packet->getFormData(), true);
			if(!is_array($decoded)){
				return null;
			}
			$fixed = $this->fixArray($decoded);
			$json = json_encode($fixed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
			if($json === false || $json === $packet->getFormData()){
				return null;
			}
			return ModalFormRequestPacket::create($packet->getFormId(), $json);
		}catch(\Throwable $exception){
			return null;
		}
	}

	private function fixArray(array $data): array{
		foreach($data as $key => $value){
			if(is_string($value)){
				$data[$key] = PersianUtils::fix($value);
			}elseif(is_array($value)){
				$data[$key] = $this->fixArray($value);
			}
		}
		return $data;
	}

	private function fixTextPacket(TextPacket $packet): ?TextPacket{
		try{
			$message = $packet->getMessage();
			if($message === null){
				return null;
			}
			$fixedMessage = PersianUtils::fix($message);
			$sourceName = $packet->getSourceName();
			$fixedSource = PersianUtils::fix($sourceName);
			$parameters = $packet->getParameters();
			$fixedParameters = [];
			foreach($parameters as $parameter){
				$fixedParameters[] = PersianUtils::fix($parameter);
			}
			if($fixedMessage === $message && $fixedSource === $sourceName && $fixedParameters === $parameters){
				return null;
			}
			return TextPacket::create(
				$packet->getType(),
				$packet->isNeedsTranslation(),
				$fixedSource,
				$fixedMessage,
				$fixedParameters,
				$packet->getXuid(),
				$packet->getPlatformChatId()
			);
		}catch(\Throwable $exception){
			return null;
		}
	}

	private function fixTitlePacket(SetTitlePacket $packet): ?SetTitlePacket{
		try{
			$text = $packet->getText();
			$fixedText = PersianUtils::fix($text);
			if($fixedText === $text){
				return null;
			}
			return SetTitlePacket::create(
				$packet->getType(),
				$fixedText,
				$packet->getFadeInTime(),
				$packet->getStayTime(),
				$packet->getFadeOutTime(),
				$packet->getXuid(),
				$packet->getPlatformOnlineId()
			);
		}catch(\Throwable $exception){
			return null;
		}
	}

}
