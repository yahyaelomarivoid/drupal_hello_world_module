<?php

namespace Drupal\hello_world\Controller;

use Drupal\Core\Controller\ControllerBase;


/**
 * Display the markup.
 *
 * @return array
 *   Return markup array.
 */
class HelloController extends ControllerBase
{

    public function content()
    {
        return [
            '#type' => 'markup',
            '#markup' => $this->t('hello world from controller')
        ];
    }

}