<?php
declare(strict_types=1);
namespace App\Controller\Api;

use App\Dto\TaskInput;
use App\Entity\Task;
use App\Entity\User;
use App\Repository\TaskRepository;
use App\Security\TaskVoter;
use App\Service\TaskService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;


#[Route('/api/v1', name: 'api_', format: 'json')]
final class TaskController extends AbstractController
{
     public function __construct(
        private TaskRepository $tasks,
        private TaskService $service,
     ) {}





     #[Route('/csrf', name: 'csrf', methods: ['GET'])]
public function csrf(CsrfTokenManagerInterface $tokens): JsonResponse
{
        $response = $this->json([
        'token' => $tokens->getToken('task_write')->getValue(),
        ]);
        
        $response->headers->set('Cache-Control', 'no-store');
        return $response;
}


#[Route('/tasks', name: 'task_list',
  methods: ['GET'])]
public function list(Request $request, #[CurrentUser] User $user):
    JsonResponse
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 20);

        if ($page < 1 || $page > 10000 || $limit < 1 || $limit > 100) {
             throw new BadRequestHttpException('Invalid pagination.');
        }
        $items = $this->tasks->pageFor($user, $page, $limit);
        return $this->json([
            'items' => array_map($this->view(...), $items),
            'page' => $page,
            'limit' => $limit,
        ]);
}


///<summary> </summary>

#[Route('/tasks/{id}', name: 'task_get', requirements: ['id' => '\d+'],
        methods: ['GET'])]
public function get(int $id): JsonResponse
    {
        return $this->json($this->view($this->ownedTask($id)));
    }




    
///<summary>Create a Task </summary>
#[Route('/tasks', name: 'task_create', methods: ['POST'])]
    public function create(
        Request $request,
        #[CurrentUser] User $user,
        #[MapRequestPayload(acceptFormat: 'json',
        serializationContext: ['allow_extra_attributes' => false])]
                TaskInput $input,
             ): JsonResponse {

        $this->checkWriteToken($request);
        $task = $this->service->create($user, $input);

        return $this->json($this->view($task), 201, [
            'Location' => $this->generateUrl('api_task_get', [
                 'id' => $task->getId(),
            ]),
        ]);
    }







    #[Route('/tasks/{id}', name: 'task_replace', requirements: ['id' => '\d+'],
        methods: ['PUT'])]
     public function replace(int $id, Request $request,
        #[MapRequestPayload(acceptFormat: 'json',
         serializationContext: ['allow_extra_attributes' => false])]
        TaskInput $input,
    ): JsonResponse {
            $this->checkWriteToken($request);
            $task = $this->ownedTask($id);
            $this->service->rename($task, $input);
            return $this->json($this->view($task));
    }






#[Route('/tasks/{id}/complete', name: 'task_complete',
        requirements: ['id' => '\d+'], methods: ['POST'])]
    public function complete(int $id, Request $request): JsonResponse
    {
            $this->checkWriteToken($request);
            $task = $this->ownedTask($id);
            $this->service->complete($task);

            return $this->json($this->view($task));
    }


    #[Route('/tasks/{id}', name: 'task_delete', requirements: ['id' => '\d+'],
        methods: ['DELETE'])]
    public function delete(int $id, Request $request): Response
    {
            $this->checkWriteToken($request);
            $this->service->delete($this->ownedTask($id));
            return new Response('', 204);
    }








#Help region

    private function ownedTask(int $id): Task
    {
        $task = $this->tasks->find($id);
        if (!$task || !$this->isGranted(TaskVoter::ACCESS, $task)) {
        throw $this->createNotFoundException('Task not found.');
        }
        return $task;
    }


private function checkWriteToken(Request $request): void
    {
        if (!$this->isCsrfTokenValid(
        'task_write', $request->headers->get('X-CSRF-TOKEN')
                ))
                 {

        throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
    }



 /** @return array<string, int|string|null> */
    private function view(Task $task): array
    {

        return [
        'id' => $task->getId(),
        'title' => $task->getTitle(),
        'status' => $task->getStatus()->value,
        'createdAt' => $task->getCreatedAt()->format(DATE_ATOM),
      ];
    }
}