<?php

namespace App\Traits;

use App\Models\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;

trait NotificationTrait
{
    private function getFirebaseAccessToken()
    {
        $serviceAccountPath = storage_path('app/firebase-credentials.json');

        $client = new \Google\Client();
        $client->setAuthConfig($serviceAccountPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $token = $client->fetchAccessTokenWithAssertion();

        if (isset($token['error'])) {
            Log::error('FCM ACCESS TOKEN ERROR', $token);
            return null;
        }

        return $token['access_token'];
    }

    private function sendFcmV1($title, $body, $token, $data = [])
    {
        $projectId = 'hodor-e2e1f';

        $accessToken = $this->getFirebaseAccessToken();

        if (!$accessToken) {
            return [
                'success' => false,
                'message' => 'Unable to get Firebase access token',
            ];
        }

        if (empty($token)) {
            return [
                'success' => false,
                'message' => 'FCM token is empty',
            ];
        }

        $data = empty($data) ? new \stdClass() : $data;

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = (string) $value;
            }
        }

        $payload = [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => $data,
                'android' => [
                    'notification' => [
                        'sound' => 'default',
                    ],
                ],
            ],
        ];

        Log::info('FCM V1 payload prepared', [
            'payload' => $payload,
        ]);

        $response = Http::withToken($accessToken)
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

        Log::info('FCM V1 response', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        return $response->json() ?? $response->body();
    }

    public function sendNotifications($user, $CourseID, $type, $translationData = [])
    {
        $message = $this->notificationMessage($user, $type, $translationData);

        $notification = Notification::create([
            'title' => $message['title'],
            'body' => $message['body'],
            'type' => $type,
            'data' => $translationData,
            'user_id' => $user->id,
            'course_id' => $CourseID
        ]);

        if (!$notification) {
            Log::error('Notification DB create failed');
            return null;
        }

        $dataToSend = [
            'notification_id' => $notification->id,
            'course_id' => $CourseID,
            'type' => $type,
            'not_read_notifications_count' => Notification::NonReadNotificationsCount(),
        ];

        return $this->sendFcmV1(
            $message['title'],
            $message['body'],
            $user->fcmtoken,
            $dataToSend
        );
    }

    public function notificationMessage(User $user, string $key, array $data = []): array
    {
        $lang = $user->language ?? 'ar';

        $messages = [
            'drop_user' => [
                'ar' => [
                    'title' => 'إلغاء مشاركة',
                    'body' => 'لقد قام :name بإلغاء مشاركتك من تفقد :Course',
                ],
                'en' => [
                    'title' => 'Removed from Course',
                    'body' => ':name removed you from :Course',
                ],
            ],

            'invitation' => [
                'ar' => [
                    'title' => 'دعوة للمشاركة في تفقد',
                    'body' => 'لقد دعاك :name للمشاركة في تفقد :Course',
                ],
                'en' => [
                    'title' => 'Course Invitation',
                    'body' => ':name invited you to join :Course',
                ],
            ],

            'answer_invitation' => [
                'ar' => [
                    'title' => 'قبول الدعوة',
                    'body' => 'لقد قام :name بقبول الانضمام إلى تفقد :Course',
                ],
                'en' => [
                    'title' => 'Invitation Accepted',
                    'body' => ':name accepted joining :Course',
                ],
            ],

            'reject_invitation' => [
                'ar' => [
                    'title' => 'رفض الدعوة',
                    'body' => 'لقد قام :name برفض الانضمام إلى تفقد :Course',
                ],
                'en' => [
                    'title' => 'Invitation Rejected',
                    'body' => ':name rejected joining :Course',
                ],
            ],

            'withdrawal' => [
                'ar' => [
                    'title' => 'انسحاب من التفقد',
                    'body' => 'لقد قام :name بالانسحاب من تفقد :Course',
                ],
                'en' => [
                    'title' => 'Withdrawal from Course',
                    'body' => ':name withdrew from :Course',
                ],
            ],
        ];

        $message = $messages[$key][$lang] ?? $messages[$key]['ar'] ?? [
            'title' => '',
            'body' => '',
        ];

        return [
            'title' => $this->replaceNotificationVariables($message['title'], $data),
            'body' => $this->replaceNotificationVariables($message['body'], $data),
        ];
    }


    private function replaceNotificationVariables(string $text, array $data): string
    {
        foreach ($data as $key => $value) {
            $text = str_replace(':' . $key, $value, $text);
        }

        return $text;
    }

    public function sendNotificationTest($title, $body, $token, $data)
    {
        Log::info('FCM TEST INPUTS', [
            'title' => $title,
            'body' => $body,
            'token_start' => !empty($token) ? substr($token, 0, 15) . '...' : null,
            'data' => $data,
        ]);

        return $this->sendFcmV1($title, $body, $token, $data ?? []);
    }
}
