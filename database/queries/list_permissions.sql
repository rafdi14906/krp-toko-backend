select
  r.name as role_name,
  p.name as permission_name,
  m.name as menu_name,
  m.url,
  m.route,
  m.parent_id,
  m.id as menu_id
from
  roles r
join role_has_permissions rhp on rhp.role_id = r.id
join permissions p on p.id = rhp.permission_id
join permission_menu pm on pm.permission_id = p.id
join menus m on m.id = pm.menu_id
order by r.id, m.id, m.order_number
