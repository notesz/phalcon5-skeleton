<?php

namespace Skeleton\Common\Controllers;

/**
 * Base controller.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */
class ControllerBase extends \Phalcon\Mvc\Controller
{
    protected array $keycloakUser = [];

    public function initialize(): void
    {
        $this->setKeycloak();
    }

    public function forward404(): bool
    {
        $this->dispatcher->forward([
            'controller' => 'error',
            'action'     => 'error404'
        ]);

        return false;
    }

    protected function setKeycloak(): void
    {
        $this->keycloakUser = [];
        if ($this->getDI()->getConfig()->keycloak->enable === true) {
            $this->keycloakUser = $this->getDI()->getKeycloak()->getUserDetails();
        }
        $this->view->setVar('keycloakUser', $this->keycloakUser);
    }
}
