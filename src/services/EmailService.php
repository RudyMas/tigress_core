<?php

namespace Service;

use PHPMailer\PHPMailer\Exception;
use Tigress\Email;

/**
 * Service class for handling email operations. (PHP version 8.5)
 *
 * @author Rudy Mas <rudy.mas@rudymas.be>
 * @copyright 2026, rudymas.be. (http://www.rudymas.be/)
 * @license Apache License 2.0 (http://www.apache.org/licenses/LICENSE-2.0)
 * @version 2026.10.22.0
 * @package Tigress\Service
 */
class EmailService
{
    private Email $email;

    public function __construct()
    {
        $this->email = new Email();
        $this->email->setupMail(
            CONFIG->email->host,
            CONFIG->email->secure,
            CONFIG->email->auth->user,
            CONFIG->email->auth->pass
        );
    }

    /**
     * Sends an email to the specified recipient with the given subject and body.
     *
     * @param array $from
     * @param array $to
     * @param string $subject
     * @param string $body
     * @return bool
     * @throws Exception
     */
    public function sendEmail(array $from, array $to, string $subject, string $body): bool
    {
        return $this->email->sendMail(
            $from,
            [$to],
            $subject,
            $body,
            SYSTEM->debug,
            ['email' => 'rudy.mas@go-next.be', 'name' => 'Rudy Mas']
        );
    }
}