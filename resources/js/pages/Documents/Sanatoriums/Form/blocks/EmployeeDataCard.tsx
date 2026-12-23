import { Card, Col, Row, Input, Divider, Button, Form, DatePicker } from "antd";
import { PlusCircleOutlined } from "@ant-design/icons";
import { ApplicationLabels, Relative } from "../../types";
import EmployeeDataRelatives from "./EmployeeDataRelatives";
import { FormEmployeeFields, FormErrors, FormSetData } from "../types";
import { declineFio } from "@/utils/declineFio";
import dayjs from "dayjs";

const { Item: FormItem } = Form;

interface EmployeeProps {
  labels: ApplicationLabels;
  data: FormEmployeeFields;
  setData: FormSetData<FormEmployeeFields>;
  errors: FormErrors<FormEmployeeFields>;
  dateFormat: string;
}
export default function EmployeeDataCard({ labels, data, errors, setData, dateFormat }: EmployeeProps): React.JSX.Element {
  const handleUpdateRelativeItem = (field: keyof Omit<Relative, 'id'>, id: string, value: string|null) => {
    setData('user_relatives', data.user_relatives.map((item) =>
      item.id === id ? { ...item, [field]: value } : item
    ));
  };

  const handleAddRelativeItem = () => {
    setData('user_relatives', [
      ...data.user_relatives,
      { id: crypto.randomUUID(), type: '', name: '', birthdate: '' },
    ]);
  };

  const handleDeleteRelativeItem = (id: string) => {
    setData('user_relatives', data.user_relatives.filter((item) => item.id !== id));
  };

  return (
    <Card title="Данные сотрудника">
      <Row gutter={[12, 12]}>
        {([
          'user_name',
          'user_name_genitive',
          'user_name_dative',
          'user_organization',
          'user_department',
          'user_position',
          'user_place',
          'user_telephone_inner',
          'user_telephone_outer',
        ] as const).map((attribute) => (
          <Col span={8} key={attribute}>
            <FormItem
              layout="vertical"
              label={labels[attribute]}
              validateStatus={errors[attribute] ? 'error' : ''}
              help={errors[attribute]}
              extra={
                attribute === 'user_name_genitive' || attribute === 'user_name_dative'
                  ? 'Подставляется автоматически из ФИО, можно изменить'
                  : undefined
              }
            >
              <Input
                value={data[attribute] ?? ''}
                onChange={e => {
                  const value = e.target.value;
                  setData(attribute, value);
                  if (attribute === 'user_name') {
                    const { genitive, dative } = declineFio(value);
                    setData('user_name_genitive', genitive);
                    setData('user_name_dative', dative);
                  }
                }}
              />
            </FormItem>
          </Col>
        ))}
        <Col span={8}>
          <FormItem
            layout="vertical"
            label={labels.user_birthday}
            required
            validateStatus={errors.user_birthday ? 'error' : ''}
            help={errors.user_birthday}
          >
            <DatePicker
              style={{ width: '100%' }}
              placeholder={labels.user_birthday}
              format={dateFormat}
              value={data.user_birthday ? dayjs(data.user_birthday) : null}
              onChange={(date) => setData('user_birthday', date ? date.format('YYYY-MM-DD') : '')}
            />
          </FormItem>
        </Col>
        <Col span={24}>
          <Divider>Семья</Divider>
          <EmployeeDataRelatives
            labels={labels}
            errors={errors}
            relatives={data.user_relatives ?? []}
            handleUpdate={handleUpdateRelativeItem}
            handleDelete={handleDeleteRelativeItem}
            dateFormat={dateFormat}
          />
          <Button key="1" htmlType="button" icon={<PlusCircleOutlined />} onClick={handleAddRelativeItem}>
            Добавить
          </Button>
        </Col>
      </Row>
    </Card>
  );
};
