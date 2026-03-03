<?php

namespace Drupal\hello_world\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\hello_world\Service\HelloApiClient;

/**
 * Display the markup.
 */
class HelloController extends ControllerBase
{

    /**
     * The Hello API Client service.
     *
     * @var \Drupal\hello_world\Service\HelloApiClient
     */
    protected $apiClient;

    /**
     * Constructs a HelloController object.
     *
     * @param \Drupal\hello_world\Service\HelloApiClient $api_client
     *   The Hello API Client service.
     */
    public function __construct(HelloApiClient $api_client)
    {
        $this->apiClient = $api_client;
    }

    /**
     * {@inheritdoc}
     */
    public static function create(ContainerInterface $container)
    {
        return new static(
            $container->get('hello_world.api_client')
        );
    }

    /**
     * Content callback for the hello world page.
     *
     * @return array
     *   A render array.
     */
    public function content()
    {
        $apiResponse = $this->apiClient->fetchData();

        return [
            '#theme' => 'hello_world_remote',
            '#data' => $apiResponse['data'],
            '#error' => $apiResponse['error'],
        ];
    }

}