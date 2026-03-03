<?php

namespace Drupal\hello_world\Service;

use GuzzleHttp\ClientInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Component\Serialization\Json;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Service to interact with an external API.
 */
class HelloApiClient
{
    use StringTranslationTrait;

    /**
     * The HTTP client.
     *
     * @var \GuzzleHttp\ClientInterface
     */
    protected $httpClient;

    /**
     * The logger channel factory.
     *
     * @var \Drupal\Core\Logger\LoggerChannelInterface
     */
    protected $logger;

    /**
     * Constructs a new HelloApiClient object.
     *
     * @param \GuzzleHttp\ClientInterface $http_client
     *   The HTTP client.
     * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $logger_factory
     *   The logger channel factory.
     */
    public function __construct(ClientInterface $http_client, LoggerChannelFactoryInterface $logger_factory)
    {
        $this->httpClient = $http_client;
        $this->logger = $logger_factory->get('hello_world');
    }

    /**
     * Fetches data from a mock external API.
     *
     * @return array
     *   An array containing the response data and any error messages.
     */
    public function fetchData()
    {
        $result = [
            'data' => NULL,
            'error' => NULL,
        ];

        try {
            // Trying to reach a public dummy API.
            $response = $this->httpClient->request('GET', 'https://jsonplaceholder.typicode.com/todos/1', [
                'timeout' => 5,
            ]);

            if ($response->getStatusCode() == 200) {
                $body = $response->getBody()->getContents();
                $result['data'] = Json::decode($body);
            }
        } catch (\Exception $e) {
            // Log the exception utilizing the injected logger service.
            $this->logger->error('API request failed: @message', ['@message' => $e->getMessage()]);
            $result['error'] = $this->t('Could not fetch data from the remote server at this time.');
        }

        return $result;
    }

}
