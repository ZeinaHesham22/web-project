</tr>
                <?php else: ?>
                  <?php foreach ($users as $user): ?>
                    <?php
                      $name = (string) ($user['name'] ?? '');
                      $parts = preg_split('/\s+/', trim($name)) ?: [];
                      $initials = '';
                      foreach (array_slice($parts, 0, 2) as $part) {
                          if ($part !== '') {
                              $initials .= mb_strtoupper(mb_substr($part, 0, 1));
                          }
                      }
                      if ($initials === '') {
                          $initials = 'U';
                      }

                      $role = strtolower((string) ($user['role'] ?? 'employee'));
                      $roleClass = $role === 'it' ? 'role-it' : 'role-employee';
                      $userId = (int) ($user['id'] ?? 0);
                      $isSelf = isset($currentUser['id']) && (int) $currentUser['id'] === $userId;
                    ?>
                    <tr>
                      <td class="ticket-id"><?= $userId ?></td>
                      <td>
                        <div class="user-cell">
                          <span class="avatar"><?= htmlspecialchars($initials) ?></span>
                          <span class="name"><?= htmlspecialchars($name) ?></span>
                        </div>
                      </td>
                      <td class="col-email"><?= htmlspecialchars((string) ($user['email'] ?? '')) ?></td>
                      <td><span class="dept-pill"><?= htmlspecialchars((string) ($user['department'] ?? '')) ?></span></td>
                      <td><span class="role-pill <?= $roleClass ?>"><?= htmlspecialchars($role) ?></span></td>
                      <td><?= htmlspecialchars((string) ($user['created_at'] ?? '')) ?></td>
                      <td>
                        <div class="row-actions">
                          <a href="#" class="icon-btn edit" title="Edit"><i class="bi bi-pencil-square"></i></a>
                          <?php if (!$isSelf): ?>
                            <form action="../actions/delete_user.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                              <input type="hidden" name="id" value="<?= $userId ?>">
                              <button type="submit" class="icon-btn delete border-0 bg-transparent" title="Delete">
                                <i class="bi bi-trash3"></i>
                              </button>
                            </form>
                          <?php endif; ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../JavaScript/userlist.js"></script>
  </body>
</html>