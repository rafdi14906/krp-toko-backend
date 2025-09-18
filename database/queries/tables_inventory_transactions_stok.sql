-- basic
select
    itrx.item_batch_id,
    sum(itrm.quantity)
from inventory_transactions itrx
join (
    select
        id,
        case when type = 'out' then quantity * -1 else quantity end quantity
    from inventory_transactions
) itrm on itrm.id = itrx.id
group by item_batch_id;

-- stock
create view item_stock_batches as
select
    it.id item_id,
    it.name item_name,
    it.sku,
    it.alias,
    it.unit,
    it.type,
    itrx.item_batch_id,
    ibs.batch_number,
    ibs.cost_per_unit,
    sum(itrm.quantity) quantity,
    sum(itrm.quantity) * ibs.cost_per_unit valuation
from inventory_transactions itrx
join (
    select
        id,
        case when type = 'out' then quantity * -1 else quantity end quantity
    from inventory_transactions
) itrm on itrm.id = itrx.id
join item_batches ibs on ibs.id = itrx.item_batch_id
join items it on it.id = ibs.item_id
group by
    it.id,
    it.name,
    it.sku,
    it.alias,
    it.unit,
    it.type,
    itrx.item_batch_id,
    ibs.cost_per_unit,
    ibs.batch_number
having quantity > 0;