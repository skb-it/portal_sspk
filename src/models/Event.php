<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Event{
     public function __construct(
         private ?int $id,
        private string $title,
        private string $location,
        private string $category,
        private DateTimeImmutable $startsAt,
        private DateTimeImmutable $endsAt,
        private ?int $createdBy,
        ) {   
        }
        
        public function getId(): ?int
        {
            return $this->id;
        }

        public function getCreatedBy(): ?int
        {
            return $this->createdBy;
        }

        public function canBeDeletedBy(User $user): bool
        {
            return $user->isAdmin() || ($this->createdBy !== null && $this->createdBy === $user->getId());
        }

        public function getTitle(): string
        {
            return $this->title;
        }

        public function getLocation(): string
        {
            return $this->location;
        }

        public function getCategory(): string
        {
            return $this->category;
        }

        public function getStartsAt(): DateTimeImmutable
        {
            return $this->startsAt;
        }

        public function getEndsAt(): DateTimeImmutable
        {
            return $this->endsAt;
        }

        public function getFormattedHours(): string
        {
            return $this->startsAt->format('H:i') . '-' . $this->endsAt->format("H:i");
        }

        public function getRelativeDayLabel(): string
        {
            $today = new DateTimeImmutable('today');
            $eventDay = $this->startsAt->setTime(0, 0);
            $days = (int) $today->diff($eventDay)->format('%r%a');

            return match (true) {
                $days < 0 => 'minęło',
                $days === 0 => 'dzisiaj',
                $days === 1 => 'jutro',
                default => "za {$days} dni",
            };
        }

        public function getShortWeekday(): string
        {
            $days = ['', 'Pn', 'Wt', 'Śr', 'Cz', 'Pt', 'Sb', 'Nd'];

            return $days[(int) $this->startsAt->format('N')];
        }

        public function getCategoryColorVar(): string
        {
            return match ($this->category) {
                'Posiedzenie' => 'var(--cat-1)',
                'Szkolenie' => 'var(--cat-2)',
                default => 'var(--cat-3)',
            };
        }

    }
