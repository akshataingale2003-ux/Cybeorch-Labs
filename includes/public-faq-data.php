<?php
declare(strict_types=1);

require_once __DIR__ . '/public-services-data.php';

/** Platform, training, and support FAQs (faq.php). */
function publicFaqPlatformItems(): array
{
    return [
        [
            'question' => 'How do I register for a webinar or bootcamp?',
            'answer'   => 'Create a free account, browse <a href="' . url('webinars.php') . '" style="color:var(--cyber-accent)">upcoming webinars</a> or <a href="' . url('bootcamps.php') . '" style="color:var(--cyber-accent)">bootcamps</a>, and complete checkout. You will receive confirmation on your dashboard and by email when payment is successful.',
        ],
        [
            'question' => 'What payment methods are accepted?',
            'answer'   => 'We support secure online payments through our payment gateway (UPI, cards, and net banking where enabled). All transactions are processed over SSL-encrypted connections.',
        ],
        [
            'question' => 'Can I get a refund if I cannot attend?',
            'answer'   => 'Refund eligibility depends on the program type and how close the start date is. Please read our <a href="' . url('refund.php') . '" style="color:var(--cyber-accent)">Refund Policy</a> or contact support with your registration details.',
        ],
        [
            'question' => 'Will I receive a certificate?',
            'answer'   => 'Paid bootcamps and selected programs include a certificate of completion when attendance and assessment requirements are met. Verify credentials on our <a href="' . url('verify-certificate.php') . '" style="color:var(--cyber-accent)">certificate verification</a> page; details are listed on each program page.',
        ],
        [
            'question' => 'How do I access live sessions?',
            'answer'   => 'After enrollment, log in to your dashboard for session links, schedules, and materials. Join a few minutes early to test audio and video.',
        ],
        [
            'question' => 'I forgot my password. What should I do?',
            'answer'   => 'Use the <a href="' . url('forgot-password.php') . '" style="color:var(--cyber-accent)">Forgot Password</a> page with your registered email. If you still need help, contact us via the <a href="' . url('contact.php') . '" style="color:var(--cyber-accent)">contact form</a>.',
        ],
    ];
}

/** All visible FAQ items on faq.php (platform + CYBEORCH services). */
function publicFaqAllPageItems(): array
{
    return array_merge(publicFaqPlatformItems(), publicServicesFaqItems());
}

/**
 * Render FAQ accordion items (faq.php style).
 *
 * @param array<int, array{question: string, answer: string}> $items
 */
function renderPublicFaqAccordionItems(array $items, string $accordionId, int $startIndex = 1, bool $expandFirst = false): void
{
    foreach ($items as $index => $item) {
        $num = $startIndex + $index;
        $collapseId = 'faq' . $num;
        $isFirst = $expandFirst && $index === 0;
        $question = htmlspecialchars((string) $item['question'], ENT_QUOTES, 'UTF-8');
        $answer = (string) $item['answer'];

        echo '      <div class="accordion-item">' . "\n";
        echo '        <h2 class="accordion-header">' . "\n";
        echo '          <button class="accordion-button' . ($isFirst ? '' : ' collapsed') . '" type="button" data-bs-toggle="collapse" data-bs-target="#' . $collapseId . '"' . ($isFirst ? ' aria-expanded="true"' : '') . '>' . $question . '</button>' . "\n";
        echo '        </h2>' . "\n";
        echo '        <div id="' . $collapseId . '" class="accordion-collapse collapse' . ($isFirst ? ' show' : '') . '" data-bs-parent="#' . $accordionId . '">' . "\n";
        echo '          <div class="accordion-body">' . $answer . '</div>' . "\n";
        echo '        </div>' . "\n";
        echo '      </div>' . "\n";
    }
}
