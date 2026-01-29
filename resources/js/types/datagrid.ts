/**
 * Tipos para o DataGrid Component
 */

/**
 * Definição de uma coluna do grid
 */
export interface Column {
    /** Chave única que identifica a coluna nos dados */
    key: string;

    /** Label exibido no cabeçalho da coluna */
    label: string;

    /** Se a coluna pode ser ordenada ao clicar no cabeçalho */
    sortable?: boolean;

    /** Se a célula pode ser editada com duplo clique */
    editable?: boolean;

    /** Largura CSS da coluna (ex: '100px', '20%') */
    width?: string;

    /** Alinhamento do conteúdo da coluna */
    align?: 'left' | 'center' | 'right';
}

/**
 * Ação customizada que aparece em cada linha
 */
export interface CustomAction {
    /** Label do botão de ação */
    label: string;

    /** Ícone opcional */
    icon?: string;

    /** Callback executado ao clicar na ação */
    onClick: (row: any, rowIndex: number) => void;

    /** Variante do botão */
    variant?: 'default' | 'outline' | 'destructive' | 'ghost';
}

/**
 * Props do DataGrid
 */
export interface DataGridProps {
    columns: Column[];
    data: any[];
    editable?: boolean;
    selectable?: boolean;
    showMenubar?: boolean;
    pagination?: boolean;
    pageSize?: number;
    loading?: boolean;
    onEdit?: (row: any, column: string, value: any) => void;
    onDelete?: (row: any, rowIndex: number) => void;
    onAdd?: () => void;
    onExport?: (data: any[]) => void;
    customActions?: CustomAction[];
}
