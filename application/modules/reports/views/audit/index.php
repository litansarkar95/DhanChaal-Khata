<style>
.filter-form { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; }
.filter-form .ff { min-width: 145px; flex: 1 1 145px; }
.filter-form .ff-search { min-width: 190px; flex: 1.3 1 190px; }
.filter-form .ff-btns { display: flex; gap: 8px; }
.badge-act { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; }
.act-INSERT { background: #dcfce7; color: #166534; }
.act-UPDATE { background: #fef3c7; color: #92400e; }
.act-DELETE { background: #fee2e2; color: #991b1b; }
.act-LOGIN { background: #dbeafe; color: #1e40af; }
.act-LOGOUT { background: #e2e8f0; color: #334155; }
.act-FAILED_LOGIN { background: #fce7f3; color: #9d174d; }
.row-changed { background-color: #fffbeb !important; }
.row-added { background-color: #f0fdf4 !important; }
.row-removed { background-color: #fef2f2 !important; }
.val-old { color: #b91c1c; font-family: monospace; font-size: 12px; word-break: break-word; }
.val-new { color: #15803d; font-family: monospace; font-size: 12px; word-break: break-word; }
.val-plain { color: #1e293b; font-family: monospace; font-size: 12px; word-break: break-word; }
.json-pre { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; max-height: 220px; overflow: auto; font-size: 11.5px; margin-bottom: 0; }
@media print { .no-print { display: none !important; } }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
  <h1 class="page-title mb-0 mt-1">Audit Logs</h1>
  <button type="button" onclick="window.print();" class="btn btn-light border btn-sm">
    <i class="bi bi-printer"></i> Print
  </button>
</div>

<div class="card">
  <div class="card-body border-bottom no-print">
    <form class="filter-form" method="get" action="<?= site_url('reports/audit_logs'); ?>">
      <div class="ff">
        <label class="form-label" for="fFromDate">From Date</label>
        <input type="text" class="form-control datepicker" id="fFromDate" name="from_date" value="<?= html_escape($from_date); ?>" placeholder="dd-mm-yyyy" autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fToDate">To Date</label>
        <input type="text" class="form-control datepicker" id="fToDate" name="to_date" value="<?= html_escape($to_date); ?>" placeholder="dd-mm-yyyy" autocomplete="off">
      </div>

      <div class="ff">
        <label class="form-label" for="fActionType">Action</label>
        <select class="form-select select2" id="fActionType" name="action_type">
          <option value="">All Actions</option>
          <?php foreach (['INSERT', 'UPDATE', 'DELETE', 'LOGIN', 'LOGOUT', 'FAILED_LOGIN'] as $act): ?>
            <option value="<?= $act; ?>" <?= (($filters['action_type'] ?? '') === $act) ? 'selected' : ''; ?>><?= $act; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="ff">
        <label class="form-label" for="fTableName">Table</label>
        <select class="form-select select2" id="fTableName" name="table_name">
          <option value="">All Tables</option>
          <?php foreach (($tables_list ?? []) as $tbl): ?>
            <option value="<?= html_escape($tbl); ?>" <?= (($filters['table_name'] ?? '') === $tbl) ? 'selected' : ''; ?>><?= html_escape($tbl); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="ff" style="max-width: 120px;">
        <label class="form-label" for="fUserId">User ID</label>
        <input type="number" min="1" class="form-control" id="fUserId" name="user_id" value="<?= html_escape($filters['user_id'] ?? ''); ?>" placeholder="All">
      </div>

      <div class="ff ff-search">
        <label class="form-label" for="fQuery">Search</label>
        <div class="input-group search-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search" class="form-control" id="fQuery" name="q" value="<?= html_escape($filters['q'] ?? ''); ?>" placeholder="Description, table, ID or IP" autocomplete="off">
        </div>
      </div>

      <div class="ff-btns">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
        <a href="<?= site_url('audit_logs'); ?>" class="btn btn-light border"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table mb-0 table-stack">
      <thead>
        <tr>
          <th>#</th>
          <th>Date &amp; Time</th>
          <th>Action</th>
          <th>Table</th>
          <th>Record ID</th>
          <th>User</th>
          <th>Description</th>
          <th>IP</th>
          <th class="no-print">Details</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($logs)): ?>
          <?php $sl = isset($offset) ? (int) $offset + 1 : 1; ?>
          <?php foreach ($logs as $idx => $log): ?>
            <?php $act_cls = 'act-' . preg_replace('/[^A-Za-z0-9_]/', '', (string) ($log->action_type ?? 'UPDATE')); ?>
            <tr>
              <td data-label="#"><div class="cv"><?= $sl++; ?></div></td>
              <td data-label="Date &amp; Time">
                <div class="cv"><?= !empty($log->created_at) ? date('d-m-Y h:i A', strtotime($log->created_at)) : '—'; ?></div>
              </td>
              <td data-label="Action">
                <div class="cv"><span class="badge-act <?= html_escape($act_cls); ?>"><?= html_escape($log->action_type); ?></span></div>
              </td>
              <td data-label="Table">
                <div class="cv"><strong><?= html_escape($log->table_name); ?></strong></div>
              </td>
              <td data-label="Record ID">
                <div class="cv"><?= html_escape($log->record_id ?? '—'); ?></div>
              </td>
              <td data-label="User">
                <div class="cv"><?= !empty($log->user_id) ? 'ID: ' . (int) $log->user_id : 'System'; ?></div>
              </td>
              <td data-label="Description">
                <div class="cv"><?= html_escape($log->description ?? '—'); ?></div>
              </td>
              <td data-label="IP">
                <div class="cv"><code><?= html_escape($log->ip_address ?? '—'); ?></code></div>
              </td>
              <td class="cell-action no-print" data-label="Details">
                <div class="cv">
                  <?php if (!empty($log->old_parsed) || !empty($log->new_parsed)): ?>
                    <button type="button" class="btn btn-light border btn-sm btn-view-diff" data-bs-toggle="modal" data-bs-target="#diffModal" data-log-index="<?= (int) $idx; ?>">
                      <i class="bi bi-eye"></i> Old vs New
                    </button>
                  <?php else: ?>
                    <span class="text-muted small">—</span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="text-center py-4 text-muted">No audit log records found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

<div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
    <span class="text-muted">
        <?php
            $total = isset($total_rows) ? (int) $total_rows : count($logs ?? []);
            $start = (!empty($logs)) ? ((isset($offset) ? (int) $offset : 0) + 1) : 0;
            $end   = (!empty($logs)) ? ($start + count($logs) - 1) : 0;
            echo "Show {$start} to {$end} of {$total} entries";
        ?>
    </span>
    <?php if (!empty($pagination_links)): ?>
        <?php echo $pagination_links; ?>
    <?php endif; ?>
</div>

<!-- Old vs New Modal -->
<div class="modal fade no-print" id="diffModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Old vs New Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="diffMeta" class="alert alert-light border py-2 px-3 small mb-3"></div>
        <div class="table-responsive">
          <table class="table table-bordered table-sm mb-3">
            <thead>
              <tr>
                <th>Field</th>
                <th>Old Value</th>
                <th>New Value</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="diffBody"></tbody>
          </table>
        </div>
        <div class="row g-2">
          <div class="col-sm-6">
            <label class="form-label small text-muted">Old JSON</label>
            <pre class="json-pre" id="oldJson"></pre>
          </div>
          <div class="col-sm-6">
            <label class="form-label small text-muted">New JSON</label>
            <pre class="json-pre" id="newJson"></pre>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$modal_data = [];
foreach (($logs ?? []) as $i => $l) {
    $modal_data[$i] = [
        'action'      => $l->action_type ?? '',
        'table'       => $l->table_name ?? '',
        'record_id'   => $l->record_id ?? '—',
        'created_at'  => $l->created_at ?? '',
        'description' => $l->description ?? '',
        'diff'        => $l->diff_list ?? [],
        'old_raw'     => $l->old_parsed ?? [],
        'new_raw'     => $l->new_parsed ?? [],
    ];
}
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery) {
    if ($.fn.select2) $('.select2').select2({ width: '100%' });
    if ($.fn.datepicker) $('.datepicker').datepicker({ format: 'dd-mm-yyyy', autoclose: true, todayHighlight: true });
  }

  const auditData = <?= json_encode($modal_data, JSON_UNESCAPED_UNICODE); ?>;
  const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));

  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-view-diff');
    if (!btn) return;
    const item = auditData[btn.dataset.logIndex];
    if (!item) return;

    document.getElementById('diffMeta').innerHTML =
      `<strong>${esc(item.action)}</strong> on <strong>${esc(item.table)}</strong> (ID: ${esc(item.record_id)}) — ${esc(item.created_at)}` +
      (item.description ? `<br>${esc(item.description)}` : '');

    const rows = (item.diff || []).map(r => {
      const st = r.status || 'unchanged';
      const trCls = st === 'changed' ? 'row-changed' : (st === 'added' ? 'row-added' : (st === 'removed' ? 'row-removed' : ''));
      const oldCls = (st === 'changed' || st === 'removed') ? 'val-old' : 'val-plain';
      const newCls = (st === 'changed' || st === 'added') ? 'val-new' : 'val-plain';
      return `<tr class="${trCls}"><td><strong>${esc(r.field)}</strong></td><td class="${oldCls}">${esc(r.old_val)}</td><td class="${newCls}">${esc(r.new_val)}</td><td>${esc(st)}</td></tr>`;
    }).join('');

    document.getElementById('diffBody').innerHTML = rows || '<tr><td colspan="4" class="text-center text-muted">No details</td></tr>';
    document.getElementById('oldJson').textContent = JSON.stringify(item.old_raw || {}, null, 2);
    document.getElementById('newJson').textContent = JSON.stringify(item.new_raw || {}, null, 2);
  });
});
</script>