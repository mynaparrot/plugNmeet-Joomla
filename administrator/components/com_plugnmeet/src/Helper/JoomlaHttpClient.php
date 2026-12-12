<?php
/**
 * @since       2.0.0
 * @package     com_plugnmeet
 * @author      Jibon L. Costa <jibon@mynaparrot.com>
 * @copyright   Copyright (C) MynaParrot SL. All Rights Reserved
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Mynaparrot\Component\Plugnmeet\Administrator\Helper;

// No direct access
defined('_JEXEC') or die;

use Exception;
use Joomla\CMS\Http\Http;
use Joomla\CMS\Http\HttpFactory;
use Joomla\Http\Response;
use Mynaparrot\Plugnmeet\HttpClientInterface;

/**
 * PlugNmeet HTTP client built on Joomla's HTTP layer.
 *
 * @since 2.0.0
 */
class JoomlaHttpClient implements HttpClientInterface
{
	private Http $http;

	public function __construct(private readonly int $timeout = 60)
	{
		$this->http = HttpFactory::getHttp();
	}

	/**
	 * Sends a POST request and returns the response body.
	 */
	public function post(string $url, string $body, array $headers = []): string
	{
		try {
			$response = $this->http->post($url, $body, $headers, $this->timeout);
		} catch (Exception $e) {
			throw new Exception($e->getMessage());
		}

		return $this->toBody($response);
	}

	/**
	 * Sends a multipart POST request and returns the response body.
	 */
	public function uploadFile(string $url, array $multipart, array $headers = []): string
	{
		// Joomla has no multipart builder, so the body is assembled manually.
		$boundary = '----plugnmeet' . bin2hex(random_bytes(16));
		$parts    = '';

		foreach ($multipart as $part) {
			$name     = (string) $part['name'];
			$contents = (string) ($part['contents'] ?? '');

			// Only probe the filesystem for real paths, URLs must be sent as-is.
			if ($contents !== '' && !str_contains($contents, '://') && is_file($contents)) {
				$file = file_get_contents($contents);

				if ($file === false) {
					throw new Exception('Unable to read file: ' . $contents);
				}

				$parts .= "--{$boundary}\r\n"
					. "Content-Disposition: form-data; name=\"{$name}\"; filename=\"" . basename($contents) . "\"\r\n"
					. "Content-Type: application/octet-stream\r\n\r\n"
					. $file . "\r\n";
				continue;
			}

			$parts .= "--{$boundary}\r\nContent-Disposition: form-data; name=\"{$name}\"\r\n\r\n{$contents}\r\n";
		}

		$parts .= "--{$boundary}--\r\n";

		$headers['Content-Type'] = 'multipart/form-data; boundary=' . $boundary;

		return $this->post($url, $parts, $headers);
	}

	private function toBody(Response $response): string
	{
		$body = (string) $response->getBody();

		// Joomla's transports return 4xx/5xx instead of throwing; the SDK expects the body as the error message.
		if ($response->getStatusCode() >= 400) {
			$contentType = $response->getHeaderLine('Content-Type');

			// Keep gateway/nginx error pages from dumping raw HTML into the admin message.
			if (str_starts_with($contentType, 'text/html') || str_starts_with($contentType, 'text/plain')) {
				$body = trim(strip_tags($body));
			}

			throw new Exception($body);
		}

		return $body;
	}
}
